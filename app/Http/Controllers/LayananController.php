<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $layanans = Layanan::orderBy('created_at', 'desc')->get();
        return response()->json($layanans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'jenis_kendaraan' => 'required|in:Motor,Mobil,Semua',
        ]);

        $layanan = Layanan::create($validated);

        return response()->json([
            'message' => 'Layanan berhasil ditambahkan',
            'data' => $layanan
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Layanan $layanan)
    {
        return response()->json($layanan);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Layanan $layanan)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'jenis_kendaraan' => 'required|in:Motor,Mobil,Semua',
        ]);

        $layanan->update($validated);

        return response()->json([
            'message' => 'Layanan berhasil diupdate',
            'data' => $layanan
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        return response()->json([
            'message' => 'Layanan berhasil dihapus'
        ]);
    }
}
