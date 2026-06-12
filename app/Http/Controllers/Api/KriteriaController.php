<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kriterias = Kriteria::with('subKriteria')->get();

        return response()->json([
            'status' => true,
            'message' => 'Data kriteria berhasil diambil',
            'data' => $kriterias,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:kriteria',
            'nama' => 'required|string|max:255',
            'tipe' => 'required|in:benefit,cost',
            'bobot' => 'nullable|numeric|min:0|max:1',
        ]);

        $kriteria = Kriteria::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Kriteria berhasil ditambahkan',
            'data' => $kriteria,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kriteria = Kriteria::with('subKriteria')->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'Data kriteria berhasil diambil',
            'data' => $kriteria,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kriteria = Kriteria::findOrFail($id);

        $request->validate([
            'kode' => 'required|string|max:10|unique:kriteria,kode,' . $id,
            'nama' => 'required|string|max:255',
            'tipe' => 'required|in:benefit,cost',
            'bobot' => 'nullable|numeric|min:0|max:1',
        ]);

        $kriteria->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Kriteria berhasil diupdate',
            'data' => $kriteria,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->delete();

        return response()->json([
            'status' => true,
            'message' => 'Kriteria berhasil dihapus',
        ]);
    }
}
