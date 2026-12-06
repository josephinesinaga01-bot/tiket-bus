<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;

    // Tambahkan kode ini
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}