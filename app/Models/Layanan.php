<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'jenis_kendaraan',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];
}
