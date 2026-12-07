<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\UserPromoController; // <-- Tambahan Controller Promo User
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Depan (Landing Page)
Route::get('/', function () {
    return view('welcome');
});

// Grup Route yang Wajib Login (Auth Middleware)
Route::middleware('auth')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile Management (Bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- ROUTE UNTUK USER BIASA ---
    // Halaman lihat daftar promo
    Route::get('/promo-tersedia', [UserPromoController::class, 'index'])->name('promos.user');

    // Halaman daftar jadwal yang bisa dipesan
    Route::get('/pesan-tiket', [BookingController::class, 'index'])->name('bookings.index');
    
    // Halaman form pemesanan
    Route::get('/pesan-tiket/{schedule}', [BookingController::class, 'create'])->name('bookings.create');
    
    // Proses simpan pesanan (POST)
    Route::post('/pesan-tiket', [BookingController::class, 'store'])->name('bookings.store');
    
    // Halaman Struk / Mutasi Digital
    Route::get('/pesan-tiket/struk/{booking}', [BookingController::class, 'show'])->name('bookings.show');


    // --- ROUTE KHUSUS ADMIN ---
    Route::middleware(['role:admin'])->group(function () {
        // CRUD Jadwal Bus
        Route::resource('schedules', ScheduleController::class);
        
        // CRUD Promo (Admin)
        Route::resource('promos', PromoController::class);
    });
});

require __DIR__.'/auth.php';