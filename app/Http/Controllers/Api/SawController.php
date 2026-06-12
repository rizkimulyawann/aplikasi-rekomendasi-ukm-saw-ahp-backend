<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SawService;
use Illuminate\Http\Request;

class SawController extends Controller
{
    protected $sawService;

    public function __construct(SawService $sawService)
    {
        $this->sawService = $sawService;
    }

    /**
     * Trigger perhitungan SAW
     */
    public function hitung(Request $request)
    {
        try {
            $results = $this->sawService->hitungSAW();
            $ranking = $this->sawService->getRanking();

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
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get hasil ranking SAW
     */
    public function ranking()
    {
        $ranking = $this->sawService->getRanking();

        return response()->json([
            'status' => true,
            'message' => 'Data ranking SAW',
            'data' => $ranking,
        ]);
    }

    /**
     * Get riwayat perhitungan
     */
    public function riwayat()
    {
        $riwayat = $this->sawService->getRiwayat();

        return response()->json([
            'status' => true,
            'message' => 'Riwayat perhitungan',
            'data' => $riwayat,
        ]);
    }
}
