<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('lab_questions',function(Blueprint $t){
        $t->id(); $t->foreignId('teacher_id')->constrained('users')->restrictOnDelete();
        $t->string('lab_slug',100);$t->string('type',30);$t->text('prompt');$t->string('difficulty',20);
        $t->unsignedInteger('points');$t->text('feedback')->nullable();$t->json('answer_schema');
        $t->string('status',20)->default('active');$t->timestamps();$t->index(['teacher_id','status','lab_slug']);
    }); }
    public function down(): void { Schema::dropIfExists('lab_questions'); }
};
