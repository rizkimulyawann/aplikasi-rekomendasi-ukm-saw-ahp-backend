<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use App\Models\Ukm;
use App\Models\Penilaian;
use App\Models\HasilPerhitungan;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'kriteria' => Kriteria::count(),
            'ukm' => Ukm::count(),
            'penilaian' => Penilaian::count(),
            'ranking' => HasilPerhitungan::count(),
        ];

        return view('dashboard.index', compact('stats'));
    }
}
