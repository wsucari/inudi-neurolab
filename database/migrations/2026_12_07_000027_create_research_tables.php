<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('research_protocols', function (Blueprint $t) {
            $t->id(); $t->foreignId('teacher_id')->constrained('users')->restrictOnDelete();
            $t->string('title',180); $t->string('design',30); $t->text('objective');
            $t->string('outcome',150); $t->string('unit',40); $t->string('outcome_b',150)->nullable(); $t->string('unit_b',40)->nullable(); $t->text('procedure');
            $t->string('ethics_reference',180)->nullable(); $t->string('consent_version',60)->nullable();
            $t->string('status',20)->default('draft'); $t->timestamp('activated_at')->nullable(); $t->timestamp('closed_at')->nullable(); $t->timestamps();
        });
        Schema::create('research_groups', function (Blueprint $t) {
            $t->id(); $t->foreignId('protocol_id')->constrained('research_protocols')->restrictOnDelete();
            $t->string('name',80); $t->unique(['protocol_id','name']); $t->timestamps();
        });
        Schema::create('research_participants', function (Blueprint $t) {
            $t->id(); $t->foreignId('protocol_id')->constrained('research_protocols')->restrictOnDelete();
            $t->foreignId('group_id')->constrained('research_groups')->restrictOnDelete();
            $t->string('code',32)->unique(); $t->date('consent_date'); $t->string('consent_version',60);
            $t->timestamp('withdrawn_at')->nullable(); $t->timestamps();
        });
        Schema::create('research_measurements', function (Blueprint $t) {
            $t->id(); $t->foreignId('participant_id')->constrained('research_participants')->restrictOnDelete();
            $t->string('phase',20); $t->decimal('value',16,6); $t->decimal('value_b',16,6)->nullable(); $t->date('observed_on');
            $t->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $t->unique(['participant_id','phase']); $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('research_measurements'); Schema::dropIfExists('research_participants'); Schema::dropIfExists('research_groups'); Schema::dropIfExists('research_protocols');
    }
};
