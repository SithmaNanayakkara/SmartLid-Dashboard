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
    Schema::create('helmets', function (Blueprint $table) {
        $table->id();
        $table->string('helmet_code')->unique();
        $table->foreignId('worker_id')->nullable()->constrained()->cascadeOnDelete();
        $table->string('status')->default('active'); // active, inactive, damaged
        $table->unsignedTinyInteger('battery_level')->default(100);
        $table->timestamp('last_activity')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('helmets');
    }
};
