<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use App\Models\UserAhpComparison;
use App\Models\UserAhpProfile;
use App\Models\UserAhpWeight;
use App\Services\AhpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserAhpController extends Controller
{
    protected AhpService $ahpService;

    public function __construct(AhpService $ahpService)
    {
        $this->ahpService = $ahpService;
    }

    public function index()
    {
        $userId = Auth::id();

        $kriterias = Kriteria::orderBy('kode')->get();
        $kriteriaIds = $kriterias->pluck('id')->map(fn ($v) => (int) $v)->values()->all();

        $existing = UserAhpComparison::where('user_id', $userId)->get();
        $selected = [];
        foreach ($existing as $c) {
            $selected[(int) $c->kriteria_id_1][(int) $c->kriteria_id_2] = (string) number_format((float) $c->value, 6, '.', '');
        }

        $profile = UserAhpProfile::where('user_id', $userId)->first();
        $weights = UserAhpWeight::where('user_id', $userId)
            ->with('kriteria')
            ->get()
            ->keyBy('kriteria_id');

        $options = $this->ahpService->getSaatyOptions();

        return view('user.ahp.index', compact('kriterias', 'kriteriaIds', 'selected', 'profile', 'weights', 'options'));
    }

    public function store(Request $request)
    {
        $userId = Auth::id();

        $kriterias = Kriteria::orderBy('kode')->get();
        $kriteriaIds = $kriterias->pluck('id')->map(fn ($v) => (int) $v)->values()->all();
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
                    return back()->withErrors(['error' => 'Nilai perbandingan tidak valid.'])->withInput();
                }

                $comparisons[$id1][$id2] = (float) $vStr;
            }
        }

        $result = $this->ahpService->calculateFromComparisons($kriteriaIds, $comparisons);

        DB::beginTransaction();
        try {
            UserAhpComparison::where('user_id', $userId)->delete();

            foreach ($kriteriaIds as $i => $id1) {
                for ($j = $i + 1; $j < count($kriteriaIds); $j++) {
                    $id2 = $kriteriaIds[$j];
                    $v = $comparisons[$id1][$id2] ?? 1.0;
                    UserAhpComparison::create([
                        'user_id' => $userId,
                        'kriteria_id_1' => $id1,
                        'kriteria_id_2' => $id2,
                        'value' => $v,
                    ]);
                }
            }

            foreach ($result['weights'] as $kriteriaId => $weight) {
                UserAhpWeight::updateOrCreate(
                    ['user_id' => $userId, 'kriteria_id' => (int) $kriteriaId],
                    ['weight' => (float) $weight]
                );
            }

            UserAhpProfile::updateOrCreate(
                ['user_id' => $userId],
                [
                    'lambda_max' => $result['lambda_max'],
                    'ci' => $result['ci'],
                    'cr' => $result['cr'],
                ]
            );

            DB::commit();

            return redirect()->route('user.ahp.index')->with('success', 'Preferensi AHP berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan preferensi: ' . $e->getMessage()])->withInput();
        }
    }
}
