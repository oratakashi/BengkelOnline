<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class SparepartController extends Controller
{
    /**
     * Display a listing of spareparts for a transaction.
     */
    public function index(Request $request)
    {
        $transaksiId = $request->query('transaksi_id');

        if ($transaksiId) {
            $spareparts = Sparepart::where('transaksi_id', $transaksiId)->get();
        } else {
            $spareparts = Sparepart::with('transaksi')->get();
        }

        return response()->json($spareparts);
    }

    /**
     * Store a newly created sparepart.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'transaksi_id' => 'required|exists:transaksis,id',
            'nama_sparepart' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'harga_satuan' => 'required|numeric|min:0',
        ]);

        // Calculate subtotal
        $validated['subtotal'] = $validated['quantity'] * $validated['harga_satuan'];

        $sparepart = Sparepart::create($validated);

        // Recalculate total harga for transaksi
        $this->updateTotalHarga($validated['transaksi_id']);

        return response()->json([
            'message' => 'Sparepart berhasil ditambahkan',
            'data' => $sparepart
        ], 201);
    }

    /**
     * Display the specified sparepart.
     */
    public function show(Sparepart $sparepart)
    {
        return response()->json($sparepart);
    }

    /**
     * Update the specified sparepart.
     */
    public function update(Request $request, Sparepart $sparepart)
    {
        $validated = $request->validate([
            'nama_sparepart' => 'sometimes|string|max:255',
            'quantity' => 'sometimes|integer|min:1',
            'harga_satuan' => 'sometimes|numeric|min:0',
        ]);

        // Recalculate subtotal if quantity or harga_satuan changed
        if (isset($validated['quantity']) || isset($validated['harga_satuan'])) {
            $quantity = $validated['quantity'] ?? $sparepart->quantity;
            $hargaSatuan = $validated['harga_satuan'] ?? $sparepart->harga_satuan;
            $validated['subtotal'] = $quantity * $hargaSatuan;
        }

        $sparepart->update($validated);

        // Recalculate total harga for transaksi
        $this->updateTotalHarga($sparepart->transaksi_id);

        return response()->json([
            'message' => 'Sparepart berhasil diupdate',
            'data' => $sparepart
        ]);
    }

    /**
     * Remove the specified sparepart.
     */
    public function destroy(Sparepart $sparepart)
    {
        $transaksiId = $sparepart->transaksi_id;
        $sparepart->delete();

        // Recalculate total harga for transaksi
        $this->updateTotalHarga($transaksiId);

        return response()->json([
            'message' => 'Sparepart berhasil dihapus'
        ]);
    }

    /**
     * Update total harga for transaksi including spareparts
     */
    private function updateTotalHarga($transaksiId)
    {
        $transaksi = Transaksi::findOrFail($transaksiId);

        // Calculate layanan total
        $layananTotal = $transaksi->layanans()->sum('harga');

        // Calculate sparepart total
        $sparepartTotal = $transaksi->spareparts()->sum('subtotal');

        // Update total harga
        $transaksi->update([
            'total_harga' => $layananTotal + $sparepartTotal
        ]);
    }
}

