<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('sensor_data', function (Blueprint $table) {
        $table->id();
        $table->string('worker_id')->default('W001');
        $table->float('g_force');
        $table->float('temperature')->nullable();
        $table->string('status'); // 'Safe', 'Fall Detected', 'High Temp'
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensor_data');
    }
};
