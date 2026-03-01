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
    Schema::create('routes', function (Blueprint $table) {
        $table->id();
        
        $table->foreignId('agency_id')->constrained('agencies')->cascadeOnDelete();
        
        $table->string('origin_city');
        $table->string('destination_city');
        $table->decimal('regular_price', 12, 2);
        $table->decimal('charter_price', 12, 2);
        $table->time('departure_time');
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};