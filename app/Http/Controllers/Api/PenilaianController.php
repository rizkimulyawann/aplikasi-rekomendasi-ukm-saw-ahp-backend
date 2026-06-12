<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Penilaian::with(['ukm', 'kriteria', 'subKriteria']);

        // Filter by ukm_id jika ada
        if ($request->has('ukm_id')) {
            $query->where('ukm_id', $request->ukm_id);
        }

        // Jika user login, filter hanya penilaian admin (user_id = null) atau penilaian user sendiri
        if ($request->user()) {
            $user = $request->user();
            if ($user->isUser()) {
                // User hanya bisa lihat penilaian admin atau penilaian sendiri
                $query->where(function($q) use ($user) {
                    $q->whereNull('user_id') // Penilaian admin
                      ->orWhere('user_id', $user->id); // Penilaian sendiri
                });
            } else {
                // Admin bisa lihat semua penilaian admin (user_id = null)
                $query->whereNull('user_id');
            }
        } else {
            // Public: hanya penilaian admin
            $query->whereNull('user_id');
        }

        $penilaians = $query->get();

        return response()->json([
            'status' => true,
            'message' => 'Data penilaian berhasil diambil',
            'data' => $penilaians,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'ukm_id' => 'required|exists:ukm,id',
            'kriteria_id' => 'required|exists:kriteria,id',
            'sub_kriteria_id' => 'required|exists:sub_kriteria,id',
            'nilai' => 'nullable|numeric|min:0',
        ]);

        // Validasi nilai maksimal berdasarkan kriteria
        $kriteria = \App\Models\Kriteria::findOrFail($request->kriteria_id);
        $subKriteria = \App\Models\SubKriteria::findOrFail($request->sub_kriteria_id);
        
        // Jika nilai diinput manual, validasi tidak boleh melebihi nilai maksimal sub-kriteria untuk kriteria ini
        if ($request->filled('nilai')) {
            $maxNilaiSubKriteria = \App\Models\SubKriteria::where('kriteria_id', $kriteria->id)->max('nilai');
            if ($request->nilai > $maxNilaiSubKriteria) {
                return response()->json([
                    'status' => false,
                    'message' => "Nilai tidak boleh melebihi maksimal untuk kriteria ini (Max: {$maxNilaiSubKriteria})",
                ], 422);
            }
        }

        // Tentukan user_id berdasarkan role
        $userId = null; // Default untuk admin
        if ($request->user() && $request->user()->isUser()) {
            $userId = $request->user()->id; // User penilaian pribadi
        }

        // Gunakan nilai yang diinput atau nilai dari sub-kriteria yang dipilih
        $nilaiFinal = $request->nilai ?? $subKriteria->nilai ?? 0;

        // Gunakan updateOrCreate untuk menghindari duplicate
        $penilaian = Penilaian::updateOrCreate(
            [
                'ukm_id' => $request->ukm_id,
                'kriteria_id' => $request->kriteria_id,
                'user_id' => $userId, // null untuk admin, user_id untuk user
            ],
            [
                'sub_kriteria_id' => $request->sub_kriteria_id,
                'nilai' => $nilaiFinal,
            ]
        );

        return response()->json([
            'status' => true,
            'message' => 'Penilaian berhasil ditambahkan',
            'data' => $penilaian->load(['ukm', 'kriteria', 'subKriteria']),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $penilaian = Penilaian::with(['ukm', 'kriteria', 'subKriteria'])->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'Data penilaian berhasil diambil',
            'data' => $penilaian,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $penilaian = Penilaian::findOrFail($id);

        $request->validate([
            'ukm_id' => 'required|exists:ukm,id',
            'kriteria_id' => 'required|exists:kriteria,id',
            'sub_kriteria_id' => 'required|exists:sub_kriteria,id',
            'nilai' => 'nullable|numeric',
        ]);

        $penilaian->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Penilaian berhasil diupdate',
            'data' => $penilaian->load(['ukm', 'kriteria', 'subKriteria']),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $penilaian = Penilaian::findOrFail($id);
        $penilaian->delete();

        return response()->json([
            'status' => true,
            'message' => 'Penilaian berhasil dihapus',
        ]);
    }
}
