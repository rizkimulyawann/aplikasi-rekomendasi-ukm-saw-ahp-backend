<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\SawService;
use App\Models\HasilPerhitungan;
use Illuminate\Http\Request;

class SawController extends Controller
{
    protected $sawService;

    public function __construct(SawService $sawService)
    {
        $this->sawService = $sawService;
    }

    public function index()
    {
        $rankings = HasilPerhitungan::with('ukm')
            ->orderBy('ranking', 'asc')
            ->get();
        
        return view('saw.index', compact('rankings'));
    }

    public function hitung(Request $request)
    {
        try {
            $results = $this->sawService->hitungSAW();
            return redirect()->route('saw.index')->with('saw_result', $results)->with('success', 'Perhitungan SAW berhasil');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
