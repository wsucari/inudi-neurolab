<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('autoevaluation_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('lab_attempt_id')->nullable()->constrained('lab_attempts')->nullOnDelete();
            $table->string('module_slug', 80);
            $table->string('module_title', 150);
            $table->unsignedSmallInteger('attempt_number');
            $table->unsignedSmallInteger('score');
            $table->unsignedSmallInteger('max_score');
            $table->decimal('achievement_percentage', 5, 2);
            $table->text('feedback')->nullable();
            $table->dateTime('completed_at');
            $table->string('verification_code', 32)->unique();
            $table->string('integrity_hash', 64);
            $table->timestamps();
            $table->unique(['student_id', 'module_slug', 'attempt_number'], 'autoeval_student_module_attempt_unique');
            $table->index(['student_id', 'completed_at']);
            $table->index(['module_slug', 'completed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autoevaluation_results');
    }
};
