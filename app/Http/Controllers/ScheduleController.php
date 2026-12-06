<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Bus;
use App\Models\Route;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        // Ambil data jadwal beserta relasi bus dan route-nya
        $schedules = Schedule::with(['bus', 'route'])->get();
        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        // Ambil data bus dan route buat ditampilin di dropdown form
        $buses = Bus::all();
        $routes = Route::all();
        return view('schedules.create', compact('buses', 'routes'));
    }

    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'bus_id' => 'required',
            'route_id' => 'required',
            'departure_time' => 'required|date',
            'price' => 'required|numeric',
            'available_seats' => 'required|numeric',
        ]);

        // Simpan ke database
        Schedule::create($request->all());
        
        // Balik ke halaman index dengan pesan sukses
        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function edit(Schedule $schedule)
    {
        $buses = Bus::all();
        $routes = Route::all();
        return view('schedules.edit', compact('schedule', 'buses', 'routes'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        // Validasi input
        $request->validate([
            'bus_id' => 'required',
            'route_id' => 'required',
            'departure_time' => 'required|date',
            'price' => 'required|numeric',
            'available_seats' => 'required|numeric',
        ]);

        // Update data di database
        $schedule->update($request->all());
        
        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil diupdate!');
    }

    public function destroy(Schedule $schedule)
    {
        // Hapus data
        $schedule->delete();
        
        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dihapus!');
    }
}