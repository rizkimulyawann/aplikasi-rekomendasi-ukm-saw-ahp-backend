@extends('layouts.user-auth')

@section('title', 'Rekomendasi Global')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-globe"></i> Rekomendasi Global</h2>
</div>

<div class="alert alert-info">
    <i class="bi bi-info-circle"></i> 
    <strong>Rekomendasi Global</strong> adalah agregasi dari semua perhitungan ranking personal user.
</div>

@if($rekomendasi->count() > 0)
    <div class="card">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="bi bi-list-ol"></i> Ranking UKM Berdasarkan Rekomendasi Global</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th style="width: 80px;">Ranking</th>
                            <th>Nama UKM</th>
                            <th>Rata-rata Nilai</th>
                            <th>Jumlah User</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rekomendasi as $item)
                            <tr>
                                <td>
                                    @if($item['ranking'] == 1)
                                        <span class="badge bg-warning text-dark" style="font-size: 1.2rem;">
                                            <i class="bi bi-trophy-fill"></i> #{{ $item['ranking'] }}
                                        </span>
                                    @elseif($item['ranking'] == 2)
                                        <span class="badge bg-secondary" style="font-size: 1.1rem;">
                                            <i class="bi bi-award-fill"></i> #{{ $item['ranking'] }}
                                        </span>
                                    @elseif($item['ranking'] == 3)
                                        <span class="badge bg-danger" style="font-size: 1rem;">
                                            <i class="bi bi-award"></i> #{{ $item['ranking'] }}
                                        </span>
                                    @else
                                        <span class="badge bg-dark">#{{ $item['ranking'] }}</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $item['ukm']->nama }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $item['ukm']->kode }}</small>
                                </td>
                                <td>
                                    <strong class="text-info">{{ number_format($item['rata_rata_nilai'], 4) }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $item['jumlah_user'] }} user</span>
                                </td>
                                <td>
                                    <a href="{{ route('user.ukm.show', $item['ukm_id']) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@else
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
            <h4 class="mt-3">Belum Ada Rekomendasi Global</h4>
            <p class="text-muted">Rekomendasi akan muncul setelah admin melakukan perhitungan SAW.</p>
        </div>
    </div>
@endif
@endsection







