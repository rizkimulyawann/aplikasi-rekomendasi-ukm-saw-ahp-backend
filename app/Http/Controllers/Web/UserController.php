<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use App\Models\Ukm;
use App\Models\HasilPerhitungan;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Home page - Menampilkan rekomendasi terbaik
     */
    public function home()
    {
        try {
            $rankings = HasilPerhitungan::with('ukm')
                ->orderBy('ranking', 'asc')
                ->get();
            
            $topRankings = $rankings->take(3);
        } catch (\Exception $e) {
            $rankings = collect();
            $topRankings = collect();
        }
        
        return view('user.home', compact('rankings', 'topRankings'));
    }

    /**
     * Ranking page - Menampilkan semua ranking
     */
    public function ranking()
    {
        try {
            $rankings = HasilPerhitungan::with('ukm')
                ->orderBy('ranking', 'asc')
                ->get();
        } catch (\Exception $e) {
            $rankings = collect();
        }
        
        return view('user.ranking', compact('rankings'));
    }

    /**
     * List semua UKM
     */
    public function ukmIndex()
    {
        $ukms = Ukm::all();
        return view('user.ukm.index', compact('ukms'));
    }

    /**
     * Detail UKM
     */
    public function ukmShow($id)
    {
        $ukm = Ukm::findOrFail($id);
        
        // Ambil penilaian admin untuk UKM ini
        try {
            $penilaians = Penilaian::where('ukm_id', $ukm->id)
                ->whereNull('user_id') // Hanya penilaian admin
                ->with(['kriteria', 'subKriteria'])
                ->get();
        } catch (\Exception $e) {
            $penilaians = collect();
        }
        
        return view('user.ukm.show', compact('ukm', 'penilaians'));
    }

    public function bobotKriteria()
    {
        $kriterias = Kriteria::orderBy('kode')->get();
        $totalBobot = $kriterias->sum('bobot');

        return view('user.bobot.index', compact('kriterias', 'totalBobot'));
    }
}
