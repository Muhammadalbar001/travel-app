<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Panggil seeder travel untuk mengisi data agen, armada, supir, dan rute
        $this->call([
            DataTravelSeeder::class,
        ]);
    }
}