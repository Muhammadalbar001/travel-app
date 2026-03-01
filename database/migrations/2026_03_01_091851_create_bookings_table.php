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
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siapa yang pesan
        $table->foreignId('route_id')->constrained()->onDelete('cascade'); // Rute mana
        $table->string('booking_code')->unique(); // Kode booking (Contoh: TRV-2024001)
        $table->text('seats'); // Kita simpan nomor kursi dalam bentuk string (Contoh: "1,2,5")
        $table->decimal('total_price', 12, 2);
        $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
        $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};