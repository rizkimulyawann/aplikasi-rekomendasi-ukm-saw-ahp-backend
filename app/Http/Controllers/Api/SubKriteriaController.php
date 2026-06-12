<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SubKriteria;
use Illuminate\Http\Request;

class SubKriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SubKriteria::with('kriteria');

        // Filter by kriteria_id jika ada
        if ($request->has('kriteria_id')) {
            $query->where('kriteria_id', $request->kriteria_id);
        }

        $subKriterias = $query->get();

        return response()->json([
            'status' => true,
            'message' => 'Data sub kriteria berhasil diambil',
            'data' => $subKriterias,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kriteria_id' => 'required|exists:kriteria,id',
            'nama' => 'required|string|max:255',
            'nilai' => 'required|numeric|min:0',
        ]);

        $subKriteria = SubKriteria::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Sub kriteria berhasil ditambahkan',
            'data' => $subKriteria->load('kriteria'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $subKriteria = SubKriteria::with('kriteria')->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'Data sub kriteria berhasil diambil',
            'data' => $subKriteria,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $subKriteria = SubKriteria::findOrFail($id);

        $request->validate([
            'kriteria_id' => 'required|exists:kriteria,id',
            'nama' => 'required|string|max:255',
            'nilai' => 'required|numeric|min:0',
        ]);

        $subKriteria->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Sub kriteria berhasil diupdate',
            'data' => $subKriteria->load('kriteria'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $subKriteria = SubKriteria::findOrFail($id);
        $subKriteria->delete();

        return response()->json([
            'status' => true,
            'message' => 'Sub kriteria berhasil dihapus',
        ]);
    }
}
