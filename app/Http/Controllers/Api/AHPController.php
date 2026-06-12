<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AHPController extends Controller
{
    /**
     * Input/simpan bobot kriteria
     * Request format: { "bobot": [{ "kriteria_id": 1, "bobot": 0.542 }, ...] }
     */
    public function storeBobot(Request $request)
    {
        $request->validate([
            'bobot' => 'required|array',
            'bobot.*.kriteria_id' => 'required|exists:kriteria,id',
            'bobot.*.bobot' => 'required|numeric|min:0|max:1',
        ]);

        DB::beginTransaction();
        try {
            $totalBobot = 0;

            // Update bobot untuk setiap kriteria
            foreach ($request->bobot as $item) {
                $kriteria = Kriteria::findOrFail($item['kriteria_id']);
                $kriteria->update(['bobot' => $item['bobot']]);
                $totalBobot += $item['bobot'];
            }

            // Validasi total bobot harus = 1.000
            if (abs($totalBobot - 1.000) > 0.001) {
                DB::rollBack();
                return response()->json([
                    'status' => false,
                    'message' => 'Total bobot harus sama dengan 1.000. Total saat ini: ' . number_format($totalBobot, 3),
                ], 422);
            }

            DB::commit();

            $kriterias = Kriteria::all();

            return response()->json([
                'status' => true,
                'message' => 'Bobot kriteria berhasil disimpan',
                'data' => $kriterias,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Gagal menyimpan bobot: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get bobot kriteria saat ini
     */
    public function getBobot()
    {
        $kriterias = Kriteria::all();
        $totalBobot = $kriterias->sum('bobot');

        return response()->json([
            'status' => true,
            'message' => 'Data bobot kriteria',
            'data' => [
                'kriterias' => $kriterias,
                'total_bobot' => $totalBobot,
            ],
        ]);
    }
}
