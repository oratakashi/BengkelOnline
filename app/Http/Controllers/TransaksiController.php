<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Transaksi::orderBy('created_at', 'desc');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $transaksis = $query->get();

        // Attach layanan details and spareparts to each transaksi
        $transaksis->each(function ($transaksi) {
            $transaksi->layanans = $transaksi->layanans();
            $transaksi->spareparts = $transaksi->spareparts;
        });

        return response()->json($transaksis);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'jenis_kendaraan' => 'required|in:Motor,Mobil',
            'plat_nomor' => 'required|string|max:20',
            'layanan_ids' => 'required|array',
            'layanan_ids.*' => 'exists:layanans,id',
            'tanggal_servis' => 'nullable|date|after:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Calculate total price
        $layanans = Layanan::whereIn('id', $validated['layanan_ids'])->get();
        $totalHarga = $layanans->sum('harga');

        // Generate queue number
        $noAntrian = Transaksi::generateNoAntrian();

        $transaksi = Transaksi::create([
            'no_antrian' => $noAntrian,
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'no_telepon' => $validated['no_telepon'],
            'jenis_kendaraan' => $validated['jenis_kendaraan'],
            'plat_nomor' => $validated['plat_nomor'],
            'layanan_ids' => $validated['layanan_ids'],
            'total_harga' => $totalHarga,
            'status' => 'Menunggu',
            'tanggal_transaksi' => now(),
            'tanggal_servis' => $validated['tanggal_servis'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        $transaksi->layanans = $transaksi->layanans();

        return response()->json([
            'message' => 'Transaksi berhasil dibuat',
            'data' => $transaksi
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaksi $transaksi)
    {
        $transaksi->layanans = $transaksi->layanans();
        $transaksi->spareparts = $transaksi->spareparts;
        return response()->json($transaksi);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'status' => 'sometimes|in:Menunggu,Proses,Selesai,Dibatalkan',
            'nama_pelanggan' => 'sometimes|string|max:255',
            'no_telepon' => 'sometimes|string|max:20',
            'jenis_kendaraan' => 'sometimes|in:Motor,Mobil',
            'plat_nomor' => 'sometimes|string|max:20',
        ]);

        $transaksi->update($validated);
        $transaksi->layanans = $transaksi->layanans();
        $transaksi->spareparts = $transaksi->spareparts;

        return response()->json([
            'message' => 'Transaksi berhasil diupdate',
            'data' => $transaksi
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return response()->json([
            'message' => 'Transaksi berhasil dihapus'
        ]);
    }

    /**
     * Generate PDF receipt
     */
    public function generatePdf(Transaksi $transaksi)
    {
        $transaksi->layanans = $transaksi->layanans();
        $transaksi->spareparts = $transaksi->spareparts;

        $pdf = Pdf::loadView('pdf.nota', compact('transaksi'));

        return $pdf->download('Nota-' . $transaksi->no_antrian . '.pdf');
    }

    /**
     * Find transaction by code (no_antrian) for public access
     */
    public function findByCode($code)
    {
        $transaksi = Transaksi::where('no_antrian', $code)->first();

        if (!$transaksi) {
            return response()->json([
                'message' => 'Transaksi tidak ditemukan'
            ], 404);
        }

        $transaksi->layanans = $transaksi->layanans();
        $transaksi->spareparts = $transaksi->spareparts;

        return response()->json($transaksi);
    }
}
