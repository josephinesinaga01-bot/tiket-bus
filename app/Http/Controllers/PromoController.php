<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::latest()->get();
        return view('promos.index', compact('promos'));
    }

    public function create()
    {
        return view('promos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:promos|max:50',
            'discount_percentage' => 'required|numeric|min:1|max:100',
            'valid_until' => 'required|date',
        ]);

        Promo::create([
            'code' => strtoupper($request->code), // Otomatis jadi huruf besar
            'discount_percentage' => $request->discount_percentage,
            'valid_until' => $request->valid_until,
            'is_active' => true,
        ]);

        return redirect()->route('promos.index')->with('success', 'Promo berhasil ditambahkan!');
    }

    public function edit(Promo $promo)
    {
        return view('promos.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo)
    {
        $request->validate([
            'code' => 'required|max:50|unique:promos,code,' . $promo->id,
            'discount_percentage' => 'required|numeric|min:1|max:100',
            'valid_until' => 'required|date',
        ]);

        $promo->update([
            'code' => strtoupper($request->code),
            'discount_percentage' => $request->discount_percentage,
            'valid_until' => $request->valid_until,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('promos.index')->with('success', 'Promo berhasil diupdate!');
    }

    public function destroy(Promo $promo)
    {
        $promo->delete();
        return redirect()->route('promos.index')->with('success', 'Promo berhasil dihapus!');
    }
}