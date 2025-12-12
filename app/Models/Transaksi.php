<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'no_antrian',
        'nama_pelanggan',
        'no_telepon',
        'jenis_kendaraan',
        'plat_nomor',
        'layanan_ids',
        'total_harga',
        'status',
        'tanggal_transaksi',
        'tanggal_servis',
        'notes',
    ];

    protected $casts = [
        'layanan_ids' => 'array',
        'total_harga' => 'decimal:2',
        'tanggal_transaksi' => 'datetime',
        'tanggal_servis' => 'date',
    ];

    public function layanans()
    {
        return Layanan::whereIn('id', $this->layanan_ids)->get();
    }

    public function spareparts()
    {
        return $this->hasMany(Sparepart::class);
    }

    public static function generateNoAntrian()
    {
        $date = now()->format('Ymd');
        $last = self::whereDate('created_at', now())->latest()->first();
        $number = $last ? intval(substr($last->no_antrian, -4)) + 1 : 1;
        return $date . sprintf('%04d', $number);
    }
}
