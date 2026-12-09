<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * INUDI NeuroLab
 * Almacenamiento de tokens de activación estudiantil.
 *
 * Los tokens se almacenan mediante hash SHA-256.
 * Cada estudiante tendrá un único token vigente.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_activation_tokens', function (Blueprint $table) {

            // Identificador interno del registro.
            $table->id();

            // Estudiante asociado al token.
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            // Hash del token de activación.
            $table->string('token_hash', 64)->unique();

            // Fecha y hora de vencimiento.
            $table->timestamp('expires_at');

            // Fecha de utilización del token.
            $table->timestamp('used_at')->nullable();

            // Administrador responsable de generar el enlace.
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Fechas de creación y actualización.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_activation_tokens');
    }
};
