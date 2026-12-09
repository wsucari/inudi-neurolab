<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('institution_id')->nullable()->constrained('institutions')->restrictOnDelete();
        });
        // Only exact, unambiguous historical matches are migrated automatically.
        foreach (DB::table('institutions')->select('id', 'name')->get() as $institution) {
            if (DB::table('institutions')->where('name', $institution->name)->count() === 1) {
                DB::table('users')->where('institution', $institution->name)->whereNull('institution_id')->update(['institution_id' => $institution->id]);
            }
        }
        Schema::table('lab_exam_attempts', function (Blueprint $table) {
            $table->json('draft_answers')->nullable();
            $table->unsignedInteger('draft_revision')->default(0);
            $table->dateTime('draft_saved_at')->nullable();
        });
        Schema::table('autoevaluation_results', function (Blueprint $table) {
            $table->uuid('submission_id')->nullable();
            $table->json('answers')->nullable();
            $table->string('quiz_version', 64)->nullable();
            $table->boolean('server_scored')->default(false);
            $table->unique(['student_id', 'submission_id'], 'autoeval_submission_unique');
        });
        Schema::table('neurolab_audit_events', function (Blueprint $table) {
            $table->json('resource_refs')->nullable();
        });
        Schema::create('scientific_reviews', function (Blueprint $table) {
            $table->id(); $table->string('module_slug',80); $table->string('content_hash',64);
            $table->string('status')->default('pending'); $table->string('reviewer_name')->nullable();
            $table->string('credentials',500)->nullable(); $table->text('references')->nullable(); $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->dateTime('reviewed_at')->nullable(); $table->timestamps();
            $table->unique(['module_slug','content_hash']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scientific_reviews');
        Schema::table('neurolab_audit_events', fn (Blueprint $table) => $table->dropColumn('resource_refs'));
        Schema::table('autoevaluation_results', function (Blueprint $table) {
            $table->dropUnique('autoeval_submission_unique');
            $table->dropColumn(['submission_id', 'answers', 'quiz_version', 'server_scored']);
        });
        Schema::table('lab_exam_attempts', fn (Blueprint $table) => $table->dropColumn(['draft_answers', 'draft_revision', 'draft_saved_at']));
        Schema::table('users', fn (Blueprint $table) => $table->dropConstrainedForeignId('institution_id'));
    }
};
