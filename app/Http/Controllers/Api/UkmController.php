<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ukm;
use Illuminate\Http\Request;

class UkmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ukms = Ukm::all();

        return response()->json([
            'status' => true,
            'message' => 'Data UKM berhasil diambil',
            'data' => $ukms,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:ukm',
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $ukm = Ukm::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'UKM berhasil ditambahkan',
            'data' => $ukm,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $ukm = Ukm::with(['penilaian.kriteria', 'penilaian.subKriteria'])->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'Data UKM berhasil diambil',
            'data' => $ukm,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $ukm = Ukm::findOrFail($id);

        $request->validate([
            'kode' => 'required|string|max:10|unique:ukm,kode,' . $id,
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $ukm->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'UKM berhasil diupdate',
            'data' => $ukm,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $ukm = Ukm::findOrFail($id);
        $ukm->delete();

        return response()->json([
            'status' => true,
            'message' => 'UKM berhasil dihapus',
        ]);
    }
}
