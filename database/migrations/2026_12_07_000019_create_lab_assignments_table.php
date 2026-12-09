<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('lab_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->restrictOnDelete();
            $table->string('lab_slug', 80);
            $table->string('title', 150);
            $table->text('instructions')->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('due_at');
            // Se reservan estos parametros para el futuro motor de resultados.
            $table->unsignedSmallInteger('max_attempts')->default(3);
            $table->unsignedSmallInteger('max_score')->default(20);
            $table->string('status', 20)->default('published');
            $table->timestamps();
            $table->index(['classroom_id', 'status']);
        });
    }
    public function down(): void { Schema::dropIfExists('lab_assignments'); }
};
