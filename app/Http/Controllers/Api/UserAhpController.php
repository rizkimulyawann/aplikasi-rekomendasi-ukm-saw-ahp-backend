<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use App\Models\UserAhpComparison;
use App\Models\UserAhpProfile;
use App\Models\UserAhpWeight;
use App\Services\AhpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserAhpController extends Controller
{
    protected AhpService $ahpService;

    public function __construct(AhpService $ahpService)
    {
        $this->ahpService = $ahpService;
    }

    /**
     * Get preferensi AHP user (kriteria + perbandingan tersimpan + bobot + CR)
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $kriterias = Kriteria::orderBy('kode')->get();

        $existing = UserAhpComparison::where('user_id', $user->id)->get();
        $comparisons = [];
        foreach ($existing as $c) {
            $comparisons[(int) $c->kriteria_id_1][(int) $c->kriteria_id_2] = (string) number_format((float) $c->value, 6, '.', '');
        }

        $profile = UserAhpProfile::where('user_id', $user->id)->first();

        $cr = $profile ? (float) $profile->cr : null;
        $isConsistent = $cr === null ? null : ($cr <= 0.1);

        $weights = UserAhpWeight::where('user_id', $user->id)
            ->with('kriteria')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Data preferensi AHP user',
            'data' => [
                'kriterias' => $kriterias,
                'options' => $this->ahpService->getSaatyOptions(),
                'comparisons' => $comparisons,
                'profile' => $profile,
                'consistency_ratio' => $cr,
                'is_consistent' => $isConsistent,
                'weights' => $weights,
            ],
        ]);
    }

    /**
     * Simpan preferensi AHP user (pairwise) dan hitung bobot + CR
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $kriterias = Kriteria::orderBy('kode')->get();
        $kriteriaIds = $kriterias->pluck('id')->map(fn ($v) => (int) $v)->values()->all();

        if (count($kriteriaIds) < 2) {
            return response()->json([
                'status' => false,
                'message' => 'Kriteria belum cukup untuk perbandingan.',
            ], 422);
        }

        $allowedValues = array_keys($this->ahpService->getSaatyOptions());

        $request->validate([
            'comparisons' => 'required|array',
        ]);

        $input = $request->input('comparisons', []);
        $comparisons = [];

        foreach ($kriteriaIds as $i => $id1) {
            for ($j = $i + 1; $j < count($kriteriaIds); $j++) {
                $id2 = $kriteriaIds[$j];
                $v = $input[$id1][$id2] ?? '1.000000';
                $vStr = is_string($v) ? $v : (string) $v;

                if (!in_array($vStr, $allowedValues, true)) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Nilai perbandingan tidak valid.',
                    ], 422);
                }

                $comparisons[$id1][$id2] = (float) $vStr;
            }
        }

        $result = $this->ahpService->calculateFromComparisons($kriteriaIds, $comparisons);

        DB::beginTransaction();
        try {
            UserAhpComparison::where('user_id', $user->id)->delete();

            foreach ($kriteriaIds as $i => $id1) {
                for ($j = $i + 1; $j < count($kriteriaIds); $j++) {
                    $id2 = $kriteriaIds[$j];
                    $v = $comparisons[$id1][$id2] ?? 1.0;

                    UserAhpComparison::create([
                        'user_id' => $user->id,
                        'kriteria_id_1' => $id1,
                        'kriteria_id_2' => $id2,
                        'value' => $v,
                    ]);
                }
            }

            foreach ($result['weights'] as $kriteriaId => $weight) {
                UserAhpWeight::updateOrCreate(
                    ['user_id' => $user->id, 'kriteria_id' => (int) $kriteriaId],
                    ['weight' => (float) $weight]
                );
            }

            $profile = UserAhpProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'lambda_max' => $result['lambda_max'],
                    'ci' => $result['ci'],
                    'cr' => $result['cr'],
                ]
            );

            DB::commit();

            $weights = UserAhpWeight::where('user_id', $user->id)->with('kriteria')->get();

            $cr = $profile ? (float) $profile->cr : null;
            $isConsistent = $cr === null ? null : ($cr <= 0.1);

            return response()->json([
                'status' => true,
                'message' => 'Preferensi AHP berhasil disimpan',
                'data' => [
                    'profile' => $profile,
                    'consistency_ratio' => $cr,
                    'is_consistent' => $isConsistent,
                    'weights' => $weights,
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Gagal menyimpan preferensi: ' . $e->getMessage(),
            ], 500);
        }
    }
}
