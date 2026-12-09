<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('student_imports', function(Blueprint $t){
   $t->id(); $t->foreignId('classroom_id')->constrained()->restrictOnDelete();
   $t->foreignId('teacher_id')->constrained('users')->restrictOnDelete();
   $t->string('status')->default('draft'); $t->json('rows');
   $t->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
   $t->timestamp('reviewed_at')->nullable(); $t->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('student_imports'); }
};
