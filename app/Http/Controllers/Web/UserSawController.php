<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\UserAhpProfile;
use App\Models\UserAhpWeight;
use App\Services\SawService;
use App\Models\HasilPerhitungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserSawController extends Controller
{
    protected $sawService;

    public function __construct(SawService $sawService)
    {
        $this->sawService = $sawService;
    }

    /**
     * Halaman hitung SAW untuk user
     */
    public function index()
    {
        $userId = Auth::id();

        $hasWeights = UserAhpWeight::where('user_id', $userId)->exists();
        $profile = UserAhpProfile::where('user_id', $userId)->first();
        $hasRanking = HasilPerhitungan::where('user_id', $userId)->exists();

        return view('user.saw.index', compact('hasWeights', 'profile', 'hasRanking'));
    }

    /**
     * Hitung SAW untuk user (penilaian pribadi)
     */
    public function hitung(Request $request)
    {
        $userId = Auth::id();

        try {
            $results = $this->sawService->hitungSAWUser($userId);

            return redirect()->route('user.ranking.pribadi')
                ->with('success', 'Perhitungan SAW personal berhasil. Ranking pribadi sudah tersedia.')
                ->with('saw_result', $results);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Ranking pribadi user
     */
    public function rankingPribadi()
    {
        $rankings = $this->sawService->getRankingUser(Auth::id());
         
        return view('user.ranking.pribadi', compact('rankings'));
    }

    /**
     * Rekomendasi global (agregasi dari semua user)
     */
    public function rekomendasiGlobal()
    {
        $rekomendasi = $this->sawService->getRekomendasiGlobal();

        return view('user.ranking.global', compact('rekomendasi'));
    }
}
