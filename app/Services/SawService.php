<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Ukm;
use App\Models\HasilPerhitungan;
use App\Models\UserAhpWeight;
use Illuminate\Support\Facades\DB;

class SawService
{
    /**
     * Hitung SAW (Simple Additive Weighting) untuk Admin
     * 
     * Algoritma:
     * 1. Ambil matriks X (nilai penilaian)
     * 2. Normalisasi dengan rumus Benefit: R = nilai / max(nilai kolom)
     * 3. Hitung skor akhir: V = Σ(wᵢ × rᵢ)
     * 4. Simpan hasil ke database
     * 5. Return ranking
     */
    public function hitungSAW(): array
    {
        // Hapus hasil perhitungan lama
        HasilPerhitungan::truncate();

        // Ambil semua UKM
        $ukms = Ukm::all();
        
        // Ambil semua kriteria dengan bobot
        $kriterias = Kriteria::where('bobot', '>', 0)->get();
        
        if ($kriterias->isEmpty()) {
            throw new \Exception('Bobot kriteria belum diatur. Silakan atur bobot kriteria terlebih dahulu.');
        }

        $results = [];

        foreach ($ukms as $ukm) {
            // Ambil semua penilaian admin (user_id = null) untuk UKM ini
            $penilaians = Penilaian::where('ukm_id', $ukm->id)
                ->whereNull('user_id') // Hanya penilaian admin untuk perhitungan SAW
                ->with(['kriteria', 'subKriteria'])
                ->get();

            if ($penilaians->isEmpty()) {
                continue; // Skip jika belum ada penilaian
            }

            // Hitung nilai preferensi
            $nilaiPreferensi = 0;

            foreach ($kriterias as $kriteria) {
                // Cari penilaian untuk kriteria ini
                $penilaian = $penilaians->firstWhere('kriteria_id', $kriteria->id);
                
                if (!$penilaian) {
                    continue; // Skip jika belum ada penilaian untuk kriteria ini
                }

                // Ambil nilai dari penilaian.nilai (jika ada) atau fallback ke sub_kriteria.nilai
                // Ini memungkinkan admin input nilai langsung atau menggunakan nilai dari sub-kriteria
                $nilai = $penilaian->nilai ?? $penilaian->subKriteria->nilai ?? 0;

                // Normalisasi: R = nilai / max(nilai kolom)
                // Cari nilai maksimal untuk kriteria ini dari semua UKM
                $maxNilai = $this->getMaxNilaiKriteria($kriteria->id);

                if ($maxNilai > 0) {
                    $normalized = $nilai / $maxNilai;
                } else {
                    $normalized = 0;
                }

                // Hitung skor: V = Σ(wᵢ × rᵢ)
                $nilaiPreferensi += $kriteria->bobot * $normalized;
            }

            // Simpan hasil perhitungan
            HasilPerhitungan::create([
                'ukm_id' => $ukm->id,
                'nilai_preferensi' => $nilaiPreferensi,
            ]);

            $results[] = [
                'ukm_id' => $ukm->id,
                'ukm_nama' => $ukm->nama,
                'nilai_preferensi' => $nilaiPreferensi,
            ];
        }

        // Update ranking berdasarkan nilai_preferensi (tertinggi = ranking 1)
        $this->updateRanking(null);

        return $results;
    }

    /**
     * Hitung SAW untuk User (berdasarkan penilaian pribadi)
     * 
     * @param int $userId ID user yang akan dihitung
     * @return array
     */
    public function hitungSAWUser(int $userId): array
    {
        // Hapus hasil perhitungan lama untuk user ini
        HasilPerhitungan::where('user_id', $userId)->delete();

        // Ambil semua UKM
        $ukms = Ukm::all();
        
        $kriterias = Kriteria::orderBy('kode')->get();

        if ($kriterias->isEmpty()) {
            throw new \Exception('Kriteria belum tersedia.');
        }

        $userWeights = UserAhpWeight::where('user_id', $userId)->get()->keyBy('kriteria_id');
        if ($userWeights->isEmpty()) {
            throw new \Exception('Bobot preferensi AHP belum diatur. Silakan isi Preferensi AHP terlebih dahulu.');
        }

        $results = [];

        foreach ($ukms as $ukm) {
            // Ambil penilaian admin untuk UKM ini
            $penilaians = Penilaian::where('ukm_id', $ukm->id)
                ->whereNull('user_id')
                ->with(['kriteria', 'subKriteria'])
                ->get();

            if ($penilaians->isEmpty()) {
                continue; // Skip jika belum ada penilaian
            }

            // Hitung nilai preferensi
            $nilaiPreferensi = 0;

            foreach ($kriterias as $kriteria) {
                $userWeight = $userWeights[$kriteria->id]->weight ?? null;
                if ($userWeight === null) {
                    throw new \Exception('Bobot preferensi AHP belum lengkap. Silakan lengkapi Preferensi AHP.');
                }

                // Cari penilaian untuk kriteria ini
                $penilaian = $penilaians->firstWhere('kriteria_id', $kriteria->id);
                
                if (!$penilaian) {
                    continue; // Skip jika belum ada penilaian untuk kriteria ini
                }

                // Ambil nilai dari penilaian.nilai (jika ada) atau fallback ke sub_kriteria.nilai
                $nilai = $penilaian->nilai ?? $penilaian->subKriteria->nilai ?? 0;

                // Normalisasi: R = nilai / max(nilai kolom)
                // Cari nilai maksimal untuk kriteria ini dari penilaian admin
                $maxNilai = $this->getMaxNilaiKriteria($kriteria->id);

                if ($maxNilai > 0) {
                    $normalized = $nilai / $maxNilai;
                } else {
                    $normalized = 0;
                }

                // Hitung skor: V = Σ(wᵢ × rᵢ)
                $nilaiPreferensi += (float) $userWeight * $normalized;
            }

            // Simpan hasil perhitungan dengan user_id
            HasilPerhitungan::create([
                'ukm_id' => $ukm->id,
                'user_id' => $userId,
                'nilai_preferensi' => $nilaiPreferensi,
            ]);

            $results[] = [
                'ukm_id' => $ukm->id,
                'ukm_nama' => $ukm->nama,
                'nilai_preferensi' => $nilaiPreferensi,
            ];
        }

        // Update ranking berdasarkan nilai_preferensi untuk user ini
        $this->updateRanking($userId);

        return $results;
    }

    /**
     * Ambil nilai maksimal untuk suatu kriteria dari penilaian user
     */
    private function getMaxNilaiKriteriaUser(int $kriteriaId, int $userId): float
    {
        $penilaians = Penilaian::where('kriteria_id', $kriteriaId)
            ->where('user_id', $userId) // Penilaian pribadi user
            ->with('subKriteria')
            ->get();

        $maxNilai = 0;
        foreach ($penilaians as $penilaian) {
            $nilai = $penilaian->nilai ?? $penilaian->subKriteria->nilai ?? 0;
            if ($nilai > $maxNilai) {
                $maxNilai = $nilai;
            }
        }

        return $maxNilai;
    }

    /**
     * Ambil nilai maksimal untuk suatu kriteria dari semua UKM
     * Menggunakan penilaian.nilai (jika ada) atau fallback ke sub_kriteria.nilai
     */
    private function getMaxNilaiKriteria(int $kriteriaId): float
    {
        // Ambil semua penilaian admin (user_id = null) untuk kriteria ini
        $penilaians = Penilaian::where('kriteria_id', $kriteriaId)
            ->whereNull('user_id') // Hanya penilaian admin
            ->with('subKriteria')
            ->get();

        $maxNilai = 0;
        foreach ($penilaians as $penilaian) {
            // Gunakan penilaian.nilai jika ada, jika tidak gunakan sub_kriteria.nilai
            $nilai = $penilaian->nilai ?? $penilaian->subKriteria->nilai ?? 0;
            if ($nilai > $maxNilai) {
                $maxNilai = $nilai;
            }
        }

        return $maxNilai;
    }

    /**
     * Update ranking berdasarkan nilai_preferensi
     * 
     * @param int|null $userId Jika null, update ranking admin. Jika ada, update ranking user.
     */
    private function updateRanking(?int $userId = null): void
    {
        $query = HasilPerhitungan::orderBy('nilai_preferensi', 'desc');
        
        if ($userId === null) {
            // Ranking admin (user_id = null)
            $query->whereNull('user_id');
        } else {
            // Ranking user (user_id = $userId)
            $query->where('user_id', $userId);
        }
        
        $hasilPerhitungan = $query->get();
        
        $ranking = 1;
        foreach ($hasilPerhitungan as $hasil) {
            $hasil->update(['ranking' => $ranking]);
            $ranking++;
        }
    }

    /**
     * Get ranking hasil perhitungan admin
     */
    public function getRanking()
    {
        return HasilPerhitungan::with('ukm')
            ->whereNull('user_id')
            ->orderBy('ranking', 'asc')
            ->get();
    }

    /**
     * Get ranking pribadi user
     */
    public function getRankingUser(int $userId)
    {
        return HasilPerhitungan::with('ukm')
            ->where('user_id', $userId)
            ->orderBy('ranking', 'asc')
            ->get();
    }

    /**
     * Get rekomendasi global (agregasi dari semua user)
     * Menghitung rata-rata nilai_preferensi dari semua user untuk setiap UKM
     */
    public function getRekomendasiGlobal()
    {
        return HasilPerhitungan::select('ukm_id')
            ->selectRaw('AVG(nilai_preferensi) as rata_rata_nilai')
            ->selectRaw('COUNT(DISTINCT user_id) as jumlah_user')
            ->whereNotNull('user_id')
            ->groupBy('ukm_id')
            ->with('ukm')
            ->orderBy('rata_rata_nilai', 'desc')
            ->get()
            ->map(function ($item, $index) {
                return [
                    'ukm_id' => $item->ukm_id,
                    'ukm' => $item->ukm,
                    'rata_rata_nilai' => $item->rata_rata_nilai,
                    'jumlah_user' => $item->jumlah_user,
                    'ranking' => $index + 1,
                ];
            });
    }

    /**
     * Get riwayat perhitungan
     */
    public function getRiwayat()
    {
        return HasilPerhitungan::with('ukm')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}


