<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bus;
use App\Models\Route;

class BusAndRouteSeeder extends Seeder
{
    public function run(): void
    {
        // Bikin data Bus
        Bus::create(['name' => 'Sinar Jaya', 'plate_number' => 'B 1234 CD', 'capacity' => 40]);
        Bus::create(['name' => 'Rosalia Indah', 'plate_number' => 'B 5678 EF', 'capacity' => 50]);

        // Bikin data Rute
        Route::create(['origin' => 'Jakarta', 'destination' => 'Surabaya']);
        Route::create(['origin' => 'Bandung', 'destination' => 'Yogyakarta']);
    }
}