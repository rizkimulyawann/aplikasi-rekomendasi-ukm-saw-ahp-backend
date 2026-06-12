@extends('layouts.user-auth')

@section('title', 'Hasil SAW')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calculator"></i> Hasil SAW</h2>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle"></i> {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi</h5>
            </div>
            <div class="card-body">
                <p>Ranking personal dihitung dari penilaian UKM oleh admin, dengan bobot kriteria berdasarkan Preferensi AHP kamu.</p>
                
                <div class="alert alert-info">
                    <strong>Langkah-langkah:</strong>
                    <ol class="mb-0">
                        <li>Lihat hasil penilaian admin (menu: <strong>Hasil Penilaian</strong>)</li>
                        <li>Lihat bobot kriteria (menu: <strong>Bobot Kriteria</strong>)</li>
                        <li>Isi Preferensi AHP (menu: <strong>Preferensi AHP</strong>)</li>
                        <li>Klik <strong>Hitung Ranking Personal</strong></li>
                    </ol>
                </div>

                <div class="mb-3">
                    <strong>Status Preferensi AHP:</strong>
                    @if($hasWeights)
                        <span class="badge bg-success">Sudah diisi</span>
                        @if($profile)
                            <span class="ms-2 text-muted">CR: {{ number_format($profile->cr ?? 0, 4) }}</span>
                        @endif
                    @else
                        <span class="badge bg-warning text-dark">Belum diisi</span>
                    @endif
                </div>

                <div class="mb-3">
                    <strong>Status Ranking:</strong>
                    @if($hasRanking)
                        <span class="badge bg-success">Ranking personal sudah tersedia</span>
                    @else
                        <span class="badge bg-secondary">Belum ada ranking</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-lightning-charge"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    @if(!$hasWeights)
                        <a href="{{ route('user.ahp.index') }}" class="btn btn-primary">
                            <i class="bi bi-ui-checks"></i> Isi Preferensi AHP
                        </a>
                    @else
                        <form action="{{ route('user.saw.hitung') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100" onclick="return confirm('Hitung ranking personal berdasarkan Preferensi AHP kamu?')">
                                <i class="bi bi-calculator"></i> Hitung Ranking Personal
                            </button>
                        </form>
                    @endif

                    @if($hasRanking)
                        <a href="{{ route('user.ranking.pribadi') }}" class="btn btn-outline-primary">
                            <i class="bi bi-trophy-fill"></i> Lihat Ranking Personal
                        </a>
                    @endif
                    
                    <a href="{{ route('user.ranking.global') }}" class="btn btn-outline-info">
                        <i class="bi bi-globe"></i> Rekomendasi Global
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection







