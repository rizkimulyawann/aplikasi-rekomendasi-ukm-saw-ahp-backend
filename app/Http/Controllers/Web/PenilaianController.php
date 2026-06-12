<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use App\Models\Ukm;
use App\Models\Kriteria;
use App\Models\SubKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PenilaianController extends Controller
{
    public function index()
    {
        Log::info('Penilaian Index - Start', [
            'user_authenticated' => Auth::check(),
            'user_id' => Auth::id(),
            'user_email' => Auth::user() ? Auth::user()->email : null,
        ]);

        if (!Auth::check()) {
            Log::warning('Penilaian Index - User not authenticated, redirecting to login');
            return redirect()->route('login')->withErrors(['error' => 'Silakan login terlebih dahulu.']);
        }

        try {
            // Ambil semua UKM dengan status penilaian admin (user_id = null)
            $ukms = Ukm::with(['penilaian' => function($query) {
                $query->whereNull('user_id'); // Hanya penilaian admin
            }])->get();
            $kriterias = Kriteria::all();
            
            // Hitung status penilaian admin untuk setiap UKM
            $ukmsWithStatus = $ukms->map(function($ukm) use ($kriterias) {
                $penilaians = $ukm->penilaian->whereNull('user_id'); // Hanya penilaian admin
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
            
            Log::info('Penilaian Index - Success', [
                'ukm_count' => $ukmsWithStatus->count(),
            ]);
            
            return view('penilaian.index', compact('ukmsWithStatus', 'kriterias'));
        } catch (\Exception $e) {
            Log::error('Penilaian Index - Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return redirect()->route('dashboard')
                ->withErrors(['error' => 'Gagal memuat data penilaian: ' . $e->getMessage()]);
        }
    }

    public function create(Request $request)
    {
        $ukmId = $request->get('ukm_id');
        
        if (!$ukmId) {
            return redirect()->route('penilaian.index')
                ->withErrors(['error' => 'Pilih UKM terlebih dahulu']);
        }

        $ukm = Ukm::findOrFail($ukmId);
        $kriterias = Kriteria::orderBy('kode')->get();
        $subKriterias = SubKriteria::all()->groupBy('kriteria_id');
        
        // Ambil penilaian admin (user_id = null) yang sudah ada untuk UKM ini
        $existingPenilaians = Penilaian::where('ukm_id', $ukmId)
            ->whereNull('user_id') // Hanya penilaian admin
            ->with('subKriteria')
            ->get()
            ->keyBy('kriteria_id');
        
        return view('penilaian.create', compact('ukm', 'kriterias', 'subKriterias', 'existingPenilaians'));
    }

    public function store(Request $request)
    {
        Log::info('Penilaian Store - Start', [
            'user_authenticated' => Auth::check(),
            'user_id' => Auth::id(),
            'user_email' => Auth::user() ? Auth::user()->email : null,
            'session_id' => $request->session()->getId(),
            'input' => $request->all(),
        ]);

        if (!Auth::check()) {
            Log::warning('Penilaian Store - User not authenticated, redirecting to login');
            return redirect()->route('login')->withErrors(['error' => 'Session expired. Silakan login kembali.']);
        }

        $request->validate([
            'ukm_id' => 'required|exists:ukm,id',
            'kriteria' => 'required|array',
            'kriteria.*.kriteria_id' => 'required|exists:kriteria,id',
            'kriteria.*.sub_kriteria_id' => 'required|exists:sub_kriteria,id',
            'kriteria.*.nilai' => 'nullable|numeric|min:0',
        ]);

        try {
            $ukmId = $request->ukm_id;
            $kriterias = $request->kriteria;
            $errors = [];
            $successCount = 0;

            // Admin penilaian tidak punya user_id (null)
            foreach ($kriterias as $index => $kriteriaData) {
                $kriteriaId = $kriteriaData['kriteria_id'];
                $subKriteriaId = $kriteriaData['sub_kriteria_id'];
                $nilaiInput = $kriteriaData['nilai'] ?? null;

                try {
                    // Ambil sub-kriteria untuk mendapatkan nilai default
                    $subKriteria = SubKriteria::findOrFail($subKriteriaId);
                    
                    // Validasi nilai maksimal berdasarkan kriteria
                    $kriteria = Kriteria::findOrFail($kriteriaId);
                    if (!empty($nilaiInput)) {
                        $maxNilaiSubKriteria = SubKriteria::where('kriteria_id', $kriteriaId)->max('nilai');
                        if ($nilaiInput > $maxNilaiSubKriteria) {
                            $errors[] = "Kriteria {$kriteria->kode}: Nilai tidak boleh melebihi maksimal (Max: {$maxNilaiSubKriteria})";
                            continue;
                        }
                    }

                    // Gunakan nilai yang diinput atau nilai dari sub-kriteria yang dipilih
                    $nilaiFinal = $nilaiInput ?? $subKriteria->nilai ?? 0;

                    // Cek apakah sudah ada penilaian admin (user_id = null) untuk UKM dan kriteria ini
                    $existing = Penilaian::where('ukm_id', $ukmId)
                        ->where('kriteria_id', $kriteriaId)
                        ->whereNull('user_id') // Hanya penilaian admin
                        ->first();

                    if ($existing) {
                        // Update nilai
                        $existing->update([
                            'sub_kriteria_id' => $subKriteriaId,
                            'nilai' => $nilaiFinal,
                        ]);
                        $successCount++;
                    } else {
                        // Create baru (admin penilaian, user_id = null)
                        Penilaian::create([
                            'ukm_id' => $ukmId,
                            'kriteria_id' => $kriteriaId,
                            'sub_kriteria_id' => $subKriteriaId,
                            'nilai' => $nilaiFinal,
                            'user_id' => null, // Admin penilaian
                        ]);
                        $successCount++;
                    }
                } catch (\Exception $e) {
                    $errors[] = "Kriteria {$kriteriaData['kriteria_id']}: " . $e->getMessage();
                }
            }

            if (!empty($errors)) {
                return back()->withErrors(['error' => implode('<br>', $errors)])->withInput();
            }

            Log::info('Penilaian Store - Success', [
                'ukm_id' => $ukmId,
                'success_count' => $successCount,
            ]);

            return redirect()->route('penilaian.index')
                ->with('success', "Penilaian berhasil disimpan untuk {$successCount} kriteria");
        } catch (\Exception $e) {
            Log::error('Penilaian Store - Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->withErrors(['error' => 'Gagal menyimpan penilaian: ' . $e->getMessage()])->withInput();
        }
    }

    public function edit(string $id)
    {
        // Redirect ke create dengan ukm_id untuk konsistensi
        $penilaian = Penilaian::findOrFail($id);
        return redirect()->route('penilaian.create', ['ukm_id' => $penilaian->ukm_id]);
    }

    public function update(Request $request, string $id)
    {
        // Method ini tidak digunakan lagi karena kita menggunakan store untuk create/update
        // Tapi tetap ada untuk kompatibilitas dengan resource routes
        return redirect()->route('penilaian.index');
    }

    public function destroy(string $id)
    {
        $penilaian = Penilaian::findOrFail($id);
        $penilaian->delete();

        return redirect()->route('penilaian.index')->with('success', 'Penilaian berhasil dihapus');
    }
}
