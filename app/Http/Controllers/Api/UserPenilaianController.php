<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use App\Models\Ukm;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class UserPenilaianController extends Controller
{
    /**
     * List UKM untuk user input penilaian pribadi
     */
    public function index(Request $request)
    {
        // Ambil semua UKM dengan status penilaian admin (user_id = null)
        $ukms = Ukm::with(['penilaian' => function($query) {
            $query->whereNull('user_id');
        }])->get();
        
        $kriterias = Kriteria::all();
        
        // Hitung status penilaian untuk setiap UKM
        $ukmsWithStatus = $ukms->map(function($ukm) use ($kriterias) {
            $penilaians = $ukm->penilaian->whereNull('user_id');
            $completedKriteria = $penilaians->pluck('kriteria_id')->unique()->count();
            $totalKriteria = $kriterias->count();
            $isComplete = $completedKriteria == $totalKriteria && $totalKriteria > 0;
            
            return [
                'ukm' => $ukm,
                'completed_kriteria' => $completedKriteria,
                'total_kriteria' => $totalKriteria,
                'is_complete' => $isComplete,
            ];
        });
        
        return response()->json([
            'status' => true,
            'message' => 'Data UKM dengan status penilaian',
            'data' => $ukmsWithStatus,
        ]);
    }

    /**
     * Store penilaian pribadi user (semua kriteria sekaligus)
     */
    public function store(Request $request)
    {
        return response()->json([
            'status' => false,
            'message' => 'Akses ditolak. Penilaian hanya dapat dilakukan oleh admin.',
        ], 403);
    }

    /**
     * Get penilaian pribadi user untuk satu UKM
     */
    public function show(Request $request, $ukmId)
    {
        $penilaians = Penilaian::where('ukm_id', $ukmId)
            ->whereNull('user_id')
            ->with(['kriteria', 'subKriteria'])
            ->get();
        
        return response()->json([
            'status' => true,
            'message' => 'Data penilaian',
            'data' => $penilaians,
        ]);
    }
}
