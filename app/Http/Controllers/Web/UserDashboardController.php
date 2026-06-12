<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ukm;
use App\Models\HasilPerhitungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    /**
     * Dashboard untuk user yang sudah login
     */
    public function index()
    {
        $userId = Auth::id();

        try {
            $rankings = HasilPerhitungan::where('user_id', $userId)
                ->with('ukm')
                ->orderBy('ranking', 'asc')
                ->get();
            
            $topRankings = $rankings->take(3);
        } catch (\Exception $e) {
            $rankings = collect();
            $topRankings = collect();
        }

        // Ambil jumlah UKM
        $totalUkm = Ukm::count();
        
        // Ambil penilaian admin
        $penilaianAdminCount = \App\Models\Penilaian::whereNull('user_id')->count();
        
        // Cek apakah sudah ada ranking personal
        $hasRanking = HasilPerhitungan::where('user_id', $userId)->exists();

        return view('user.dashboard', compact('rankings', 'topRankings', 'totalUkm', 'penilaianAdminCount', 'hasRanking'));
    }
}
