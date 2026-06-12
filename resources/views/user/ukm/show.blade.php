@extends('layouts.user-auth')

@section('title', 'Detail UKM - ' . $ukm->nama)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-building"></i> {{ $ukm->nama }}</h2>
    <a href="{{ route('user.ukm.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi UKM</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <strong>Kode:</strong><br>
                <code>{{ $ukm->kode }}</code>
            </div>
            <div class="col-md-6 mb-3">
                <strong>Nama:</strong><br>
                {{ $ukm->nama }}
            </div>
            @if($ukm->deskripsi)
                <div class="col-12">
                    <strong>Deskripsi:</strong><br>
                    <p>{{ $ukm->deskripsi }}</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Ranking Pribadi User -->
@auth
    @php
        $userRanking = \App\Models\HasilPerhitungan::where('ukm_id', $ukm->id)
            ->where('user_id', Auth::id())
            ->first();
    @endphp
    @if($userRanking)
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-trophy-fill"></i> Ranking Personal</h5>
        </div>
        <div class="card-body text-center">
            <div class="mb-3">
                @if($userRanking->ranking == 1)
                    <span class="badge bg-warning text-dark" style="font-size: 2rem; padding: 10px 20px;">
                        <i class="bi bi-trophy-fill"></i> #{{ $userRanking->ranking }}
                    </span>
                @elseif($userRanking->ranking == 2)
                    <span class="badge bg-secondary" style="font-size: 1.8rem; padding: 10px 20px;">
                        <i class="bi bi-award-fill"></i> #{{ $userRanking->ranking }}
                    </span>
                @elseif($userRanking->ranking == 3)
                    <span class="badge bg-danger" style="font-size: 1.6rem; padding: 10px 20px;">
                        <i class="bi bi-award"></i> #{{ $userRanking->ranking }}
                    </span>
                @else
                    <span class="badge bg-dark" style="font-size: 1.5rem; padding: 10px 20px;">
                        #{{ $userRanking->ranking }}
                    </span>
                @endif
            </div>
            <h5>Nilai Preferensi</h5>
            <h3 class="text-primary">{{ number_format((float) $userRanking->nilai_preferensi, 4) }}</h3>
            <p class="text-muted">Berdasarkan Preferensi AHP kamu</p>
        </div>
    </div>
    @endif
@endauth

<!-- Penilaian Detail (Admin) -->
@if($penilaians->whereNull('user_id')->count() > 0)
<div class="card">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="bi bi-clipboard-data"></i> Detail Penilaian Admin</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kriteria</th>
                        <th>Sub Kriteria</th>
                        <th>Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penilaians->whereNull('user_id') as $penilaian)
                        <tr>
                            <td>
                                <strong>{{ $penilaian->kriteria->nama }}</strong><br>
                                <small class="text-muted">{{ $penilaian->kriteria->kode }}</small>
                            </td>
                            <td>{{ $penilaian->subKriteria->nama }}</td>
                            <td>
                                <span class="badge bg-primary">{{ number_format($penilaian->nilai, 2) }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<div class="mt-4">
    <a href="{{ route('user.ranking.pribadi') }}" class="btn btn-primary">
        <i class="bi bi-trophy-fill"></i> Lihat Ranking Pribadi
    </a>
    <a href="{{ route('user.ranking.global') }}" class="btn btn-info">
        <i class="bi bi-globe"></i> Rekomendasi Global
    </a>
</div>
@endsection
