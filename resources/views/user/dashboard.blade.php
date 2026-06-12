@extends('layouts.user-auth')

@section('title', 'Dashboard User')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0"><i class="bi bi-speedometer2"></i> Dashboard</h2>
            <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-building"></i> Total UKM</h5>
                    <h2 class="mb-0">{{ $totalUkm }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-clipboard-check"></i> Penilaian Admin</h5>
                    <h2 class="mb-0">{{ $penilaianAdminCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-trophy"></i> Top Ranking</h5>
                    <h2 class="mb-0">{{ $topRankings->count() }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-lightning-charge"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('user.ukm.index') }}" class="btn btn-outline-primary w-100">
                                <i class="bi bi-list-ul"></i> Daftar UKM
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('user.penilaian.index') }}" class="btn btn-outline-success w-100">
                                <i class="bi bi-clipboard-data"></i> Hasil Penilaian
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('user.bobot.index') }}" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-sliders"></i> Bobot Kriteria
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('user.saw.index') }}" class="btn btn-outline-warning w-100">
                                <i class="bi bi-calculator"></i> Hasil SAW
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('user.ranking.pribadi') }}" class="btn btn-outline-info w-100">
                                <i class="bi bi-trophy-fill"></i> Ranking Personal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top 3 Rankings Personal -->
    @if($topRankings->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-trophy-fill"></i> Top 3 Ranking Personal</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($topRankings as $ranking)
                        <div class="col-md-4 mb-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <div class="mb-2">
                                        @if($loop->iteration == 1)
                                            <i class="bi bi-trophy-fill text-warning" style="font-size: 3rem;"></i>
                                        @elseif($loop->iteration == 2)
                                            <i class="bi bi-award-fill text-secondary" style="font-size: 3rem;"></i>
                                        @else
                                            <i class="bi bi-award text-secondary" style="font-size: 3rem;"></i>
                                        @endif
                                    </div>
                                    <h4 class="card-title">{{ $ranking->ukm->nama }}</h4>
                                    <p class="text-muted mb-2">Ranking: <strong>#{{ $ranking->ranking }}</strong></p>
                                    <p class="text-muted mb-3">Nilai: <strong>{{ number_format($ranking->nilai_preferensi, 4) }}</strong></p>
                                    <a href="{{ route('user.ukm.show', $ranking->ukm_id) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                    <h4 class="mt-3">Belum Ada Ranking</h4>
                    <p class="text-muted">Isi Preferensi AHP dan hitung ranking personal untuk melihat hasil rekomendasi kamu.</p>
                    <div class="mt-3">
                        <a href="{{ route('user.saw.index') }}" class="btn btn-primary">
                            <i class="bi bi-calculator"></i> Hitung Ranking Personal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

