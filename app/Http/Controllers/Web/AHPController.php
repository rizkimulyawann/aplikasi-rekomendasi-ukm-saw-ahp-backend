<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AdminAhpComparison;
use App\Models\AdminAhpProfile;
use App\Models\Kriteria;
use App\Services\AhpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AHPController extends Controller
{
    protected AhpService $ahpService;

    public function __construct(AhpService $ahpService)
    {
        $this->ahpService = $ahpService;
    }

    public function index()
    {
        $kriterias = Kriteria::orderBy('kode')->get();
        $kriteriaIds = $kriterias->pluck('id')->map(fn ($v) => (int) $v)->values()->all();

        $existing = AdminAhpComparison::all();
        $selected = [];
        foreach ($existing as $c) {
            $selected[(int) $c->kriteria_id_1][(int) $c->kriteria_id_2] = (string) number_format((float) $c->value, 6, '.', '');
        }

        $profile = AdminAhpProfile::latest('id')->first();
        $totalBobot = $kriterias->sum('bobot');
        $options = $this->ahpService->getSaatyOptions();

        return view('ahp.index', compact('kriterias', 'kriteriaIds', 'selected', 'profile', 'totalBobot', 'options'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'comparisons' => 'required|array',
        ]);

        $kriterias = Kriteria::orderBy('kode')->get();
        $kriteriaIds = $kriterias->pluck('id')->map(fn ($v) => (int) $v)->values()->all();

        $comparisons = $request->input('comparisons', []);

        for ($i = 0; $i < count($kriteriaIds); $i++) {
            for ($j = $i + 1; $j < count($kriteriaIds); $j++) {
                $id1 = $kriteriaIds[$i];
                $id2 = $kriteriaIds[$j];

                if (!isset($comparisons[$id1][$id2])) {
                    return back()->withErrors(['comparisons' => 'Semua perbandingan kriteria harus diisi.'])->withInput();
                }

                $v = (float) $comparisons[$id1][$id2];
                if ($v <= 0) {
                    return back()->withErrors(['comparisons' => 'Nilai perbandingan tidak valid.'])->withInput();
                }
            }
        }

        DB::beginTransaction();
        try {
            AdminAhpComparison::query()->delete();

            for ($i = 0; $i < count($kriteriaIds); $i++) {
                for ($j = $i + 1; $j < count($kriteriaIds); $j++) {
                    $id1 = $kriteriaIds[$i];
                    $id2 = $kriteriaIds[$j];

                    AdminAhpComparison::create([
                        'kriteria_id_1' => $id1,
                        'kriteria_id_2' => $id2,
                        'value' => (float) $comparisons[$id1][$id2],
                    ]);
                }
            }

            $result = $this->ahpService->calculateFromComparisons($kriteriaIds, $comparisons);

            foreach ($result['weights'] as $kriteriaId => $weight) {
                Kriteria::where('id', (int) $kriteriaId)->update([
                    'bobot' => round((float) $weight, 3),
                ]);
            }

            AdminAhpProfile::create([
                'lambda_max' => $result['lambda_max'],
                'ci' => $result['ci'],
                'cr' => $result['cr'],
            ]);

            DB::commit();

            return redirect()->route('ahp.index')->with('success', 'Preferensi AHP berhasil disimpan dan bobot kriteria diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan bobot: ' . $e->getMessage()]);
        }
    }
}
