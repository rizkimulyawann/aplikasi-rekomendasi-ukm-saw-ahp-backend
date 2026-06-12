<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ukm;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class UserPenilaianController extends Controller
{
    /**
     * Index - List UKM untuk user input penilaian pribadi
     */
    public function index()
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
                'penilaians' => $penilaians->keyBy('kriteria_id'),
            ];
        });
        
        return view('user.penilaian.index', compact('ukmsWithStatus', 'kriterias'));
    }

    /**
     * Create - Form input penilaian pribadi untuk satu UKM
     */
    public function create(Request $request)
    {
        abort(403, 'Akses ditolak. Penilaian hanya dapat dilakukan oleh admin.');
    }

    /**
     * Store - Simpan penilaian pribadi user
     */
    public function store(Request $request)
    {
        abort(403, 'Akses ditolak. Penilaian hanya dapat dilakukan oleh admin.');
    }
}
