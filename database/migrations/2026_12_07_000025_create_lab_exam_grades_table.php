<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('lab_exam_grades',function(Blueprint $t){
  $t->id();$t->foreignId('lab_exam_attempt_id')->unique()->constrained('lab_exam_attempts')->restrictOnDelete();
  $t->foreignId('reviewed_by')->constrained('users')->restrictOnDelete();
  $t->json('manual_scores');$t->unsignedInteger('auto_points');$t->unsignedInteger('manual_points');$t->unsignedInteger('total_points');$t->unsignedInteger('max_points');$t->decimal('grade',4,2);$t->text('feedback')->nullable();$t->dateTime('published_at');$t->timestamps();
 }); }
 public function down(): void {Schema::dropIfExists('lab_exam_grades');}
};
