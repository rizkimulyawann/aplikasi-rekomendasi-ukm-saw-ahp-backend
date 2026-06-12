@extends('layouts.user')

@section('title', 'Beranda - Rekomendasi UKM')

@section('content')
<div class="text-center text-white mb-5">
    <h1 class="display-4 fw-bold mb-3">
        <i class="bi bi-trophy-fill"></i> Rekomendasi UKM Terbaik
    </h1>
    <p class="lead">Temukan UKM yang sesuai dengan preferensi Anda</p>
</div>

<!-- Top 3 Ranking -->
@if($topRankings->count() > 0)
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0"><i class="bi bi-trophy"></i> Top 3 Rekomendasi</h4>
    </div>
    <div class="card-body">
        <div class="row">
            @foreach($topRankings as $ranking)
                <div class="col-md-4 mb-3">
                    <div class="card h-100 border-{{ $loop->iteration == 1 ? 'warning' : ($loop->iteration == 2 ? 'secondary' : 'danger') }}">
                        <div class="card-body text-center">
                            <div class="ranking-badge ranking-{{ $loop->iteration }} mx-auto mb-3">
                                {{ $ranking->ranking }}
                            </div>
                            <h5 class="card-title">{{ $ranking->ukm->nama }}</h5>
                            <p class="text-muted small">{{ $ranking->ukm->kode }}</p>
                            <p class="card-text">{{ Str::limit($ranking->ukm->deskripsi, 100) }}</p>
                            <div class="mb-2">
                                <span class="badge bg-info">Skor: {{ number_format($ranking->nilai_preferensi, 4) }}</span>
                            </div>
                            <a href="{{ route('public.ukm.show', $ranking->ukm->id) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- All Rankings -->
<div class="card">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0"><i class="bi bi-list-ol"></i> Semua Rekomendasi</h4>
    </div>
    <div class="card-body">
        @if($rankings->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Ranking</th>
                            <th>Kode</th>
                            <th>Nama UKM</th>
                            <th>Skor</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rankings as $ranking)
                            <tr>
                                <td>
                                    @if($ranking->ranking == 1)
                                        <span class="ranking-badge ranking-1">{{ $ranking->ranking }}</span>
                                    @elseif($ranking->ranking == 2)
                                        <span class="ranking-badge ranking-2">{{ $ranking->ranking }}</span>
                                    @elseif($ranking->ranking == 3)
                                        <span class="ranking-badge ranking-3">{{ $ranking->ranking }}</span>
                                    @else
                                        <span class="ranking-badge ranking-other">{{ $ranking->ranking }}</span>
                                    @endif
                                </td>
                                <td>{{ $ranking->ukm->kode }}</td>
                                <td><strong>{{ $ranking->ukm->nama }}</strong></td>
                                <td>
                                    <span class="badge bg-primary">{{ number_format($ranking->nilai_preferensi, 4) }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('user.ukm.show', $ranking->ukm->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle"></i> Belum ada hasil perhitungan. Silakan hubungi admin untuk melakukan perhitungan.
            </div>
        @endif
    </div>
</div>
@endsection


