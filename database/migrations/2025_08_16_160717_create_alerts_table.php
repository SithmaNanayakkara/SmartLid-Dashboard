<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
Schema::create('alerts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('worker_id')->nullable()->constrained()->cascadeOnDelete();
    $table->foreignId('helmet_id')->nullable()->constrained()->cascadeOnDelete();
    $table->string('type'); // fatigue, yawning, fall, gas, etc.
    $table->string('severity')->default('info'); // info, warn, critical
    $table->float('score')->nullable(); // optional numeric score from Python
    $table->text('details')->nullable(); // optional extra info
    $table->timestamp('occurred_at')->useCurrent();
    $table->string('status')->default('unseen'); // unseen, seen, resolved
    $table->timestamps();
});

}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
