<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SawService;
use App\Models\HasilPerhitungan;
use App\Models\UserAhpWeight;
use Illuminate\Http\Request;

class UserSawController extends Controller
{
    protected $sawService;

    public function __construct(SawService $sawService)
    {
        $this->sawService = $sawService;
    }

    /**
     * Hitung SAW untuk user (penilaian pribadi)
     */
    public function hitung(Request $request)
    {
        $user = $request->user();
        
        try {
            $hasWeights = UserAhpWeight::where('user_id', $user->id)->exists();
            if (!$hasWeights) {
                return response()->json([
                    'status' => false,
                    'message' => 'Bobot preferensi AHP belum diatur. Silakan isi Preferensi AHP terlebih dahulu.',
                ], 422);
            }

            $results = $this->sawService->hitungSAWUser($user->id);
            $ranking = $this->sawService->getRankingUser($user->id);
            
            return response()->json([
                'status' => true,
                'message' => 'Perhitungan SAW berhasil',
                'data' => [
                    'results' => $results,
                    'ranking' => $ranking,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menghitung SAW: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get ranking pribadi user
     */
    public function rankingPribadi(Request $request)
    {
        $user = $request->user();
        
        $rankings = $this->sawService->getRankingUser($user->id);
        
        return response()->json([
            'status' => true,
            'message' => 'Ranking pribadi',
            'data' => $rankings,
        ]);
    }

    /**
     * Get rekomendasi global (agregasi dari semua user)
     */
    public function rekomendasiGlobal()
    {
        $rekomendasi = $this->sawService->getRekomendasiGlobal();
        
        return response()->json([
            'status' => true,
            'message' => 'Rekomendasi global',
            'data' => $rekomendasi,
        ]);
    }
}
