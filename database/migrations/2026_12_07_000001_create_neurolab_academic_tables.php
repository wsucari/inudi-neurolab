<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('institutions', function(Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->timestamps();
        });
        Schema::create('faculties', function(Blueprint $t) {
            $t->id(); $t->foreignId('institution_id')->constrained()->restrictOnDelete();
            $t->string('name'); $t->unique(['institution_id','name']); $t->timestamps();
        });
        Schema::create('academic_programs', function(Blueprint $t) {
            $t->id(); $t->foreignId('faculty_id')->constrained()->restrictOnDelete();
            $t->string('name'); $t->unique(['faculty_id','name']); $t->timestamps();
        });
        Schema::create('academic_periods', function(Blueprint $t) {
            $t->id(); $t->string('name',50)->unique(); $t->timestamps();
        });
        Schema::create('classrooms', function(Blueprint $t) {
            $t->id(); $t->foreignId('teacher_id')->constrained('users')->restrictOnDelete();
            $t->foreignId('academic_program_id')->constrained()->restrictOnDelete();
            $t->foreignId('academic_period_id')->constrained()->restrictOnDelete();
            $t->string('name',150); $t->string('section',40); $t->boolean('active')->default(true);
            $t->unique(['teacher_id','academic_program_id','academic_period_id','name','section'],'classrooms_unique_group'); $t->timestamps();
        });
        Schema::create('enrollments', function(Blueprint $t) {
            $t->id(); $t->foreignId('classroom_id')->constrained()->restrictOnDelete();
            $t->foreignId('student_id')->constrained('users')->restrictOnDelete();
            $t->unique(['classroom_id','student_id']); $t->timestamps();
        });
    }
    public function down(): void {
        foreach (['enrollments','classrooms','academic_periods','academic_programs','faculties','institutions'] as $table) Schema::dropIfExists($table);
    }
};
