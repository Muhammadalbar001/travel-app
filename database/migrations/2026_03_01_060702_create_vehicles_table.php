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
    Schema::create('vehicles', function (Blueprint $table) {
        $table->id();
        
        // Relasi ke tabel agencies
        $table->foreignId('agency_id')->constrained('agencies')->cascadeOnDelete();
        
        $table->string('license_plate', 20);
        $table->string('vehicle_type', 50);
        $table->integer('capacity');
        $table->enum('status', ['aktif', 'perbaikan'])->default('aktif');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};