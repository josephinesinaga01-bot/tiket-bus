<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\Promo;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Bikin Bus
        $bus1 = Bus::create(['name' => 'Sinar Jaya', 'plate_number' => 'B 1234 CD', 'capacity' => 40]);
        $bus2 = Bus::create(['name' => 'Rosalia Indah', 'plate_number' => 'B 5678 EF', 'capacity' => 50]);
        $bus3 = Bus::create(['name' => 'Gunung Harta', 'plate_number' => 'D 9012 GH', 'capacity' => 45]);

        // 2. Bikin Rute
        $rute1 = Route::create(['origin' => 'Jakarta', 'destination' => 'Surabaya']);
        $rute2 = Route::create(['origin' => 'Bandung', 'destination' => 'Yogyakarta']);
        $rute3 = Route::create(['origin' => 'Semarang', 'destination' => 'Malang']);

        // 3. Bikin Jadwal (Banyak)
        Schedule::create(['bus_id' => $bus1->id, 'route_id' => $rute1->id, 'departure_time' => Carbon::now()->addDays(1)->setHour(8), 'price' => 250000, 'available_seats' => 40]);
        Schedule::create(['bus_id' => $bus2->id, 'route_id' => $rute2->id, 'departure_time' => Carbon::now()->addDays(1)->setHour(14), 'price' => 180000, 'available_seats' => 50]);
        Schedule::create(['bus_id' => $bus3->id, 'route_id' => $rute3->id, 'departure_time' => Carbon::now()->addDays(2)->setHour(20), 'price' => 300000, 'available_seats' => 45]);
        Schedule::create(['bus_id' => $bus1->id, 'route_id' => $rute2->id, 'departure_time' => Carbon::now()->addDays(3)->setHour(10), 'price' => 220000, 'available_seats' => 40]);
        Schedule::create(['bus_id' => $bus2->id, 'route_id' => $rute3->id, 'departure_time' => Carbon::now()->addDays(3)->setHour(22), 'price' => 320000, 'available_seats' => 50]);

        // 4. Bikin Promo (Banyak)
        Promo::create(['code' => 'MUDIKASIK', 'discount_percentage' => 10, 'valid_until' => Carbon::now()->addMonths(1), 'is_active' => true]);
        Promo::create(['code' => 'LIBURAN', 'discount_percentage' => 15, 'valid_until' => Carbon::now()->addMonths(2), 'is_active' => true]);
        Promo::create(['code' => 'TRIPNUSA', 'discount_percentage' => 20, 'valid_until' => Carbon::now()->addMonths(3), 'is_active' => true]);
    }
}