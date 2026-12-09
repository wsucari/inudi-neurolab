<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('lab_attempts', function(Blueprint $t) {
            $t->id();
            $t->foreignId('lab_assignment_id')->constrained()->restrictOnDelete();
            $t->foreignId('student_id')->constrained('users')->restrictOnDelete();
            $t->unsignedSmallInteger('attempt_number');
            $t->string('status',20)->default('started');
            $t->dateTime('started_at');
            $t->dateTime('submitted_at')->nullable();
            $t->text('report')->nullable();
            $t->longText('csv_evidence')->nullable();
            $t->timestamps();
            $t->unique(['lab_assignment_id','student_id','attempt_number']);
        });
    }
    public function down(): void { Schema::dropIfExists('lab_attempts'); }
};
