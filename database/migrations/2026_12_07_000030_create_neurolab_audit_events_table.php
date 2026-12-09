<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('neurolab_audit_events', function(Blueprint $table){
            $table->id();
            // Sin FK: la referencia historica no se elimina con la cuenta.
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('actor_role',20)->nullable();
            $table->string('route_name',120);
            $table->string('http_method',10);
            $table->unsignedSmallInteger('http_status');
            $table->dateTime('occurred_at')->index();
            $table->index(['actor_id','occurred_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('neurolab_audit_events'); }
};
