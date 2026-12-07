<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;

class UserPromoController extends Controller
{
    public function index()
    {
        // Ambil promo yang aktif dan belum kadaluarsa
        $promos = Promo::where('is_active', true)
                       ->where('valid_until', '>=', date('Y-m-d'))
                       ->get();
        return view('promos.user_index', compact('promos'));
    }
}