@extends('layouts.user-auth')

@section('title', 'Ranking Personal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-trophy-fill"></i> Ranking Personal</h2>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($rankings->count() > 0)
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-list-ol"></i> Ranking UKM Berdasarkan Preferensi AHP Kamu</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th style="width: 80px;">Ranking</th>
                            <th>Nama UKM</th>
                            <th>Nilai Preferensi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rankings as $ranking)
                            <tr>
                                <td>
                                    @if($ranking->ranking == 1)
                                        <span class="badge bg-warning text-dark" style="font-size: 1.2rem;">
                                            <i class="bi bi-trophy-fill"></i> #{{ $ranking->ranking }}
                                        </span>
                                    @elseif($ranking->ranking == 2)
                                        <span class="badge bg-secondary" style="font-size: 1.1rem;">
                                            <i class="bi bi-award-fill"></i> #{{ $ranking->ranking }}
                                        </span>
                                    @elseif($ranking->ranking == 3)
                                        <span class="badge bg-danger" style="font-size: 1rem;">
                                            <i class="bi bi-award"></i> #{{ $ranking->ranking }}
                                        </span>
                                    @else
                                        <span class="badge bg-dark">#{{ $ranking->ranking }}</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $ranking->ukm->nama }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $ranking->ukm->kode }}</small>
                                </td>
                                <td>
                                    <strong class="text-primary">{{ number_format($ranking->nilai_preferensi, 4) }}</strong>
                                </td>
                                <td>
                                    <a href="{{ route('user.ukm.show', $ranking->ukm_id) }}" class="btn btn-sm btn-primary">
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
            <h4 class="mt-3">Belum Ada Ranking</h4>
            <p class="text-muted">Silakan isi Preferensi AHP dan hitung ranking personal terlebih dahulu.</p>
            <a href="{{ route('user.saw.index') }}" class="btn btn-primary">
                <i class="bi bi-calculator"></i> Hitung Ranking Personal
            </a>
        </div>
    </div>
@endif
@endsection







