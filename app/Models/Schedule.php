<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    // Tambahkan ini biar datanya bisa diinput lewat form
    protected $fillable = [
        'bus_id',
        'route_id',
        'departure_time',
        'price',
        'available_seats',
    ];

    // Relasi ke tabel Bus
    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }

    // Relasi ke tabel Route
    public function route()
    {
        return $this->belongsTo(Route::class);
    }
}