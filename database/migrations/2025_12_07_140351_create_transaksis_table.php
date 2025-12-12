<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('no_antrian')->unique();
            $table->string('nama_pelanggan');
            $table->string('no_telepon');
            $table->enum('jenis_kendaraan', ['Motor', 'Mobil']);
            $table->string('plat_nomor');
            $table->json('layanan_ids'); // Array of service IDs
            $table->decimal('total_harga', 15, 2);
            $table->enum('status', ['Menunggu', 'Proses', 'Selesai', 'Dibatalkan'])->default('Menunggu');
            $table->timestamp('tanggal_transaksi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
