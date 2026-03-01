<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Agency;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\Route;
use App\Models\Booking;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DataTravelSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Pemilik Agen
        $bosTravel = User::create([
            'name' => 'Juragan Travel',
            'email' => 'bos@travel.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567890',
            'role' => 'agen',
        ]);

        // 2. Buat Profil Agen Travelnya
        $agen = Agency::create([
            'user_id' => $bosTravel->id,
            'agency_name' => 'Bintang Borneo Trans',
            'description' => 'Melayani perjalanan darat lintas kota dengan armada terbaik dan supir berpengalaman.',
            'status' => 'verified',
        ]);

        // 3. Tambahkan Armada (Mobil)
        $mobil1 = Vehicle::create([
            'agency_id' => $agen->id,
            'license_plate' => 'DA 1234 XX',
            'vehicle_type' => 'Toyota Hiace Commuter',
            'capacity' => 14,
            'status' => 'aktif',
        ]);

        $mobil2 = Vehicle::create([
            'agency_id' => $agen->id,
            'license_plate' => 'DA 5678 YY',
            'vehicle_type' => 'Innova Reborn',
            'capacity' => 7,
            'status' => 'aktif',
        ]);

        // 4. Buat Akun & Profil Supir
        $akunSupir = User::create([
            'name' => 'Pak Budi',
            'email' => 'budi@travel.com',
            'password' => Hash::make('password123'),
            'role' => 'supir',
        ]);

        $supir1 = Driver::create([
            'agency_id' => $agen->id,
            'user_id' => $akunSupir->id,
            'license_number' => 'SIM-A-987654321',
            'status' => 'tersedia',
        ]);

        // 5. Buat Rute / Jurusan
        $rute1 = Route::create([
            'agency_id' => $agen->id,
            'origin_city' => 'Banjarmasin',
            'destination_city' => 'Palangkaraya',
            'regular_price' => 150000,
            'charter_price' => 1200000,
            'departure_time' => '10:00:00',
        ]);

        $rute2 = Route::create([
            'agency_id' => $agen->id,
            'origin_city' => 'Banjarmasin',
            'destination_city' => 'Balikpapan',
            'regular_price' => 350000,
            'charter_price' => 2500000,
            'departure_time' => '16:00:00',
        ]);

        // 6. Buat Akun Penumpang
        $penumpang = User::create([
            'name' => 'Andi Saputra',
            'email' => 'andi@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'penumpang',
        ]);

        // 7. Buat Pesanan (Transaksi Hari Ini agar masuk ke Dashboard)
        Booking::create([
            'user_id' => $penumpang->id,
            'route_id' => $rute1->id,
            'vehicle_id' => $mobil1->id,
            'driver_id' => $supir1->id,
            'booking_type' => 'reguler',
            'seat_count' => 2, // Pesan 2 kursi
            'total_price' => 300000,
            'booking_status' => 'dikonfirmasi',
            'created_at' => Carbon::now(), // Transaksi terjadi hari ini
        ]);

        Booking::create([
            'user_id' => $penumpang->id,
            'route_id' => $rute2->id,
            'vehicle_id' => $mobil2->id,
            'driver_id' => $supir1->id,
            'booking_type' => 'charter',
            'seat_count' => 7, // Charter 1 mobil full
            'total_price' => 2500000,
            'booking_status' => 'menunggu_pembayaran',
            'created_at' => Carbon::now(), // Transaksi terjadi hari ini
        ]);
    }
}