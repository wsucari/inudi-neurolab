<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('lab_exams',function(Blueprint $t){$t->id();$t->foreignId('classroom_id')->constrained('classrooms')->restrictOnDelete();$t->foreignId('teacher_id')->constrained('users')->restrictOnDelete();$t->string('lab_slug');$t->string('title');$t->dateTime('starts_at');$t->dateTime('due_at');$t->unsignedInteger('minutes');$t->unsignedInteger('max_attempts');$t->json('pool');$t->json('distribution');$t->string('status')->default('published');$t->timestamps();});
  Schema::create('lab_exam_attempts',function(Blueprint $t){$t->id();$t->foreignId('lab_exam_id')->constrained('lab_exams')->restrictOnDelete();$t->foreignId('student_id')->constrained('users')->restrictOnDelete();$t->unsignedInteger('attempt_number');$t->string('status');$t->dateTime('deadline');$t->dateTime('submitted_at')->nullable();$t->json('snapshot');$t->json('answers')->nullable();$t->json('scores')->nullable();$t->unsignedInteger('auto_points')->nullable();$t->unsignedInteger('max_points');$t->timestamps();$t->unique(['lab_exam_id','student_id','attempt_number']);});
 }
 public function down(): void {Schema::dropIfExists('lab_exam_attempts');Schema::dropIfExists('lab_exams');}
};
