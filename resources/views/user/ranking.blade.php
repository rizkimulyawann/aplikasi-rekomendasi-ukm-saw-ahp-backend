@extends('layouts.user')

@section('title', 'Ranking UKM')

@section('content')
<div class="text-center text-white mb-4">
    <h2 class="fw-bold">
        <i class="bi bi-trophy-fill"></i> Ranking UKM
    </h2>
    <p>Urutan rekomendasi UKM berdasarkan perhitungan SAW</p>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0"><i class="bi bi-list-ol"></i> Hasil Ranking</h4>
    </div>
    <div class="card-body">
        @if($rankings->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="100">Ranking</th>
                            <th>Kode</th>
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
                                        <span class="ranking-badge ranking-1">{{ $ranking->ranking }}</span>
                                    @elseif($ranking->ranking == 2)
                                        <span class="ranking-badge ranking-2">{{ $ranking->ranking }}</span>
                                    @elseif($ranking->ranking == 3)
                                        <span class="ranking-badge ranking-3">{{ $ranking->ranking }}</span>
                                    @else
                                        <span class="ranking-badge ranking-other">{{ $ranking->ranking }}</span>
                                    @endif
                                </td>
                                <td><code>{{ $ranking->ukm->kode }}</code></td>
                                <td>
                                    <strong>{{ $ranking->ukm->nama }}</strong>
                                    @if($ranking->ukm->deskripsi)
                                        <br><small class="text-muted">{{ Str::limit($ranking->ukm->deskripsi, 80) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary fs-6">{{ number_format($ranking->nilai_preferensi, 6) }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('public.ukm.show', $ranking->ukm->id) }}" class="btn btn-sm btn-primary">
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


