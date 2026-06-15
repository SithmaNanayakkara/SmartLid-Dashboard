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
    Schema::create('worker_certifications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('worker_id')->constrained()->cascadeOnDelete();
        $table->string('worker_key_hex', 66)->unique(); // 0x + 64 hex (keccak-256)
        $table->string('data_hash', 66)->nullable();
        $table->timestamp('valid_until')->nullable();
        $table->boolean('revoked')->default(false);
        $table->boolean('exists')->default(false);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('worker_certifications');
    }
};
