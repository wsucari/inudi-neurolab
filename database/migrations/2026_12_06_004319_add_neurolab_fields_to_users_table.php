<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('document_type', 20)->nullable();
            $table->string('document_number', 50)->nullable()->unique();
            $table->string('first_names', 150)->nullable();
            $table->string('last_names', 150)->nullable();

            $table->string('role', 20)->default('student')->index();
            $table->string('status', 20)->default('pending')->index();

            $table->string('institution')->nullable();
            $table->string('phone', 30)->nullable();

            $table->timestamp('approved_at')->nullable();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('last_login_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropUnique(['document_number']);
            $table->dropIndex(['role']);
            $table->dropIndex(['status']);

            $table->dropColumn([
                'document_type',
                'document_number',
                'first_names',
                'last_names',
                'role',
                'status',
                'institution',
                'phone',
                'approved_at',
                'approved_by',
                'last_login_at'
            ]);
        });
    }
};