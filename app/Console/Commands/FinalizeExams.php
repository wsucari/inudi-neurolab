<?php
namespace App\Console\Commands;

use App\Services\Neurolab\ExamAttempts;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FinalizeExams extends Command
{
    protected $signature='neurolab:finalize-exams';
    protected $description='Entrega los avances guardados de evaluaciones cuyo plazo terminó';
    public function handle(): int
    {
        $count=0;
        DB::table('lab_exam_attempts')->where('status','in_progress')->where('deadline','<=',now())->select('id')->orderBy('id')->chunkById(100,function($rows)use(&$count){foreach($rows as $row){ExamAttempts::finish($row->id);$count++;}});
        $this->info("Intentos procesados: $count");
        return self::SUCCESS;
    }
}
