<?php

namespace Tests\Feature\Neurolab;

use App\Models\User;
use App\Services\Imports\SafeXlsx;
use App\Services\Neurolab\QuestionImport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
use ZipArchive;

class ExcelSecurityTest extends TestCase
{
    use RefreshDatabase;

    private array $files = [];

    protected function tearDown(): void
    {
        foreach ($this->files as $path) {
            if (is_file($path)) {
                unlink($path);
            }
        }
        parent::tearDown();
    }

    private function book(?callable $modify = null): string
    {
        $book = new Spreadsheet;
        $sheet = $book->getActiveSheet();
        $sheet->setTitle('Estudiantes');
        $sheet->fromArray([
            ['DNI / ID', 'Apellidos', 'Nombres', 'Correo electrónico'],
            [null, "O'Connor", 'María José', 'estudiante@example.test'],
        ]);
        $sheet->setCellValueExplicit('A2', '000123', DataType::TYPE_STRING);
        if ($modify) {
            $modify($book);
        }
        $path = tempnam(sys_get_temp_dir(), 'nl-sec-');
        $this->files[] = $path;
        (new Xlsx($book))->save($path);
        $book->disconnectWorksheets();

        return $path;
    }

    private function zip(string $path, callable $modify): void
    {
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($path) === true);
        try {
            $modify($zip);
        } finally {
            $zip->close();
        }
    }

    private function classroom(): array
    {
        $teacher = User::factory()->create(['role' => 'teacher', 'status' => 'active']);
        $i = DB::table('institutions')->insertGetId(['name' => 'Universidad ficticia']);
        $f = DB::table('faculties')->insertGetId(['institution_id' => $i, 'name' => 'Educación']);
        $p = DB::table('academic_programs')->insertGetId(['faculty_id' => $f, 'name' => 'Educación']);
        $period = DB::table('academic_periods')->insertGetId(['name' => '2026-II']);
        $classroom = DB::table('classrooms')->insertGetId(['teacher_id' => $teacher->id, 'academic_program_id' => $p, 'academic_period_id' => $period, 'name' => 'Aula ficticia', 'section' => 'A', 'active' => true]);

        return [$teacher, $classroom];
    }

    public function test_regular_student_book_keeps_unicode_apostrophes_and_leading_zeros(): void
    {
        [$teacher,$classroom] = $this->classroom();
        $path = $this->book(fn ($book) => $book->getActiveSheet()->getCell('D2')->getHyperlink()->setUrl('mailto:estudiante@example.test'));
        $book = SafeXlsx::load($path, 501, 4);
        $this->assertSame('000123', $book->getActiveSheet()->getCell('A2')->getValue());
        $this->assertSame('', $book->getActiveSheet()->getCell('D2')->getHyperlink()->getUrl());
        $book->disconnectWorksheets();
        $this->actingAs($teacher)->post(route('teacher.imports.upload'), [
            'classroom_id' => $classroom, 'file' => new UploadedFile($path, 'estudiantes.xlsx', null, null, true),
        ])->assertRedirect();
        $batch = DB::table('student_imports')->first();
        $this->assertNotNull($batch);
        $row = json_decode($batch->rows, true)[0];
        $this->assertSame('000123', $row['document_number']);
        $this->assertSame("O'Connor", $row['last_names']);
        $this->assertSame('María José', $row['first_names']);
        $this->post(route('teacher.imports.submit', $batch->id))->assertRedirect()->assertSessionHasNoErrors();
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->actingAs($admin)->post(route('admin.imports.review', $batch->id), ['decision' => 'approved'])->assertRedirect()->assertSessionHasNoErrors();
        $student = User::where('email', 'estudiante@example.test')->firstOrFail();
        $this->assertSame('student', $student->role);
        $this->assertSame('pending', $student->status);
        $this->assertSame('000123', $student->document_number);
        $this->assertDatabaseHas('enrollments', ['classroom_id' => $classroom, 'student_id' => $student->id]);
        $this->postJson(route('admin.imports.review', $batch->id), ['decision' => 'approved'])->assertConflict();
        // Una segunda importación de la misma identidad no crea otra cuenta o matrícula.
        $this->actingAs($teacher)->post(route('teacher.imports.upload'), ['classroom_id' => $classroom, 'file' => new UploadedFile($path, 'estudiantes.xlsx', null, null, true)])->assertRedirect()->assertSessionHasNoErrors();
        $second = DB::table('student_imports')->latest('id')->first();
        $this->post(route('teacher.imports.submit', $second->id))->assertRedirect()->assertSessionHasNoErrors();
        $this->actingAs($admin)->post(route('admin.imports.review', $second->id), ['decision' => 'approved'])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame(1, User::where('email', $student->email)->count());
        $this->assertSame(1, DB::table('enrollments')->where('classroom_id', $classroom)->where('student_id', $student->id)->count());
    }

    public static function maliciousParts(): array
    {
        return array_map(fn ($value) => [$value], [
            'formula-header', 'formula-cell', 'xxe', 'macro', 'external-data', 'external-relationship',
            'undeclared-external-relationship', 'unsafe-hyperlink', 'traversal', 'duplicate-part',
            'too-many-parts', 'zip-bomb', 'forged-cell-range', 'malformed-xml', 'control-character',
        ]);
    }

    #[DataProvider('maliciousParts')]
    public function test_unsafe_workbooks_are_rejected_before_import(string $kind): void
    {
        $path = $this->book(function ($book) use ($kind) {
            $sheet = $book->getActiveSheet();
            if ($kind === 'formula-header') {
                $sheet->setCellValue('A1', '=1+1');
            }
            if ($kind === 'formula-cell') {
                $sheet->setCellValue('B2', '=1+1');
            }
            if ($kind === 'control-character') {
                $sheet->setCellValueExplicit('B2', "Apellido\0oculto", DataType::TYPE_STRING);
            }
            if ($kind === 'unsafe-hyperlink') {
                $sheet->getCell('D2')->getHyperlink()->setUrl('file:///never-read-this');
            }
        });
        $this->zip($path, function ($zip) use ($kind) {
            if ($kind === 'xxe') {
                $zip->addFromString('xl/workbook.xml', '<?xml version="1.0"?><!DOCTYPE workbook [<!ENTITY probe SYSTEM "file:///never-read-this">]><workbook>&probe;</workbook>');
            }
            if ($kind === 'macro') {
                $zip->addFromString('xl/vbaProject.bin', 'non-executable-test-fixture');
            }
            if ($kind === 'external-data') {
                $zip->addFromString('xl/externalLinks/externalLink1.xml', '<externalLink/>');
            }
            if (in_array($kind, ['external-relationship', 'undeclared-external-relationship'], true)) {
                $mode = $kind === 'external-relationship' ? ' TargetMode="External"' : '';
                $zip->addFromString('xl/_rels/workbook.xml.rels', '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="http://127.0.0.1:1/never-fetch"'.$mode.'/></Relationships>');
            }
            if ($kind === 'traversal') {
                $zip->addFromString('../outside.xml', '<test/>');
            }
            if ($kind === 'duplicate-part') {
                $zip->addFromString('xl/WORKBOOK.xml', '<test/>');
            }
            if ($kind === 'too-many-parts') {
                for ($i = 0; $i < 501; $i++) {
                    $zip->addFromString('docProps/test'.$i.'.xml', '<test/>');
                }
            }
            if ($kind === 'zip-bomb') {
                $zip->addFromString('docProps/oversized.xml', str_repeat('A', 10_000_001));
            }
            if ($kind === 'forged-cell-range') {
                $xml = $zip->getFromName('xl/worksheets/sheet1.xml');
                $zip->addFromString('xl/worksheets/sheet1.xml', str_replace('</sheetData>', '<row r="2"><c r="XFD999999" t="inlineStr"><is><t>fuera de rango</t></is></c></row></sheetData>', $xml));
            }
            if ($kind === 'malformed-xml') {
                $zip->addFromString('xl/workbook.xml', '<workbook><broken>');
            }
        });

        $this->expectException(InvalidArgumentException::class);
        SafeXlsx::load($path, 501, 4);
    }

    public function test_formulas_in_an_ignored_sheet_are_also_rejected(): void
    {
        $path = $this->book(function ($book) {
            $book->getActiveSheet()->setTitle('Preguntas');
            $guide = $book->createSheet();
            $guide->setTitle('Guia');
            $guide->setCellValue('A1', '=1+1');
        });
        $this->expectException(InvalidArgumentException::class);
        SafeXlsx::load($path, 201, 7, 'Preguntas', 2);
    }

    public function test_student_html_and_formula_like_names_never_create_an_import_batch(): void
    {
        [$teacher,$classroom] = $this->classroom();
        $this->actingAs($teacher);
        foreach (['<img src=x onerror=alert(1)>', '=1+1', "Apellido\ninyectado"] as $name) {
            $path = $this->book(fn ($book) => $book->getActiveSheet()->setCellValueExplicit('B2', $name, DataType::TYPE_STRING));
            $this->post(route('teacher.imports.upload'), ['classroom_id' => $classroom, 'file' => new UploadedFile($path, 'estudiantes.xlsx', null, null, true)])
                ->assertSessionHasErrors('file');
        }
        $this->assertDatabaseCount('student_imports', 0);
    }

    public function test_student_import_rejects_a_foreign_classroom(): void
    {
        [$teacher,$classroom] = $this->classroom();
        $other = User::factory()->create(['role' => 'teacher', 'status' => 'active']);
        $this->actingAs($other)->post(route('teacher.imports.upload'), ['classroom_id' => $classroom, 'file' => new UploadedFile($this->book(), 'estudiantes.xlsx', null, null, true)])
            ->assertNotFound();
        $this->assertDatabaseCount('student_imports', 0);
    }

    public function test_question_preview_and_confirmation_keep_the_normal_workflow(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher', 'status' => 'active']);
        $path = $this->book(function ($book) {
            $book->removeSheetByIndex(0);
            $sheet = $book->createSheet();
            $sheet->setTitle('Preguntas');
            $sheet->fromArray([
                QuestionImport::HEADERS,
                ['neurona-intro', 'single', '¿Qué estructura recibe señales?', 'basic', 2, 'Retroalimentación de prueba', '{"options":["Dendritas","Axón"],"correct":[0]}'],
            ]);
            $book->createSheet()->setTitle('Guia');
        });
        $this->actingAs($teacher)->post(route('teacher.question-import.preview'), ['file' => new UploadedFile($path, 'preguntas.xlsx', null, null, true)])
            ->assertRedirect(route('teacher.question-import.index'));
        $batch = session('question_import');
        $this->assertSame([], $batch['errors']);
        $this->assertCount(1, $batch['rows']);
        $this->post(route('teacher.question-import.confirm'), ['token' => $batch['token']])->assertRedirect(route('teacher.questions.index'));
        $this->assertDatabaseCount('lab_questions', 1);
        $this->post(route('teacher.question-import.confirm'), ['token' => $batch['token']])->assertForbidden();
    }

    public function test_preexisting_import_batches_cannot_inject_extra_user_attributes(): void
    {
        [$teacher,$classroom] = $this->classroom();
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $batch = DB::table('student_imports')->insertGetId(['classroom_id' => $classroom, 'teacher_id' => $teacher->id, 'status' => 'pending', 'rows' => json_encode([['document_number' => '000123', 'first_names' => 'Nombre', 'last_names' => 'Apellido', 'email' => 'estudiante@example.test', 'role' => 'admin']]), 'created_at' => now(), 'updated_at' => now()]);
        $this->actingAs($admin)->post(route('admin.imports.review', $batch), ['decision' => 'approved'])->assertSessionHasErrors('file');
        $this->assertDatabaseMissing('users', ['email' => 'estudiante@example.test']);
        $this->assertDatabaseHas('student_imports', ['id' => $batch, 'status' => 'pending']);
    }
}
