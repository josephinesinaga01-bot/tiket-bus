<?php

use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
Route::resource('schedules', ScheduleController::class)->middleware('auth');
Route::resource('promos', App\Http\Controllers\PromoController::class)->middleware('auth');
Route::middleware(['auth'])->group(function () {
    Route::get('/pesan-tiket', [App\Http\Controllers\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/pesan-tiket/{schedule}', [App\Http\Controllers\BookingController::class, 'create'])->name('bookings.create');
    Route::post('/pesan-tiket', [App\Http\Controllers\BookingController::class, 'store'])->name('bookings.store');
});