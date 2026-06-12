@extends('layouts.app')

@section('title', 'SAW - Perhitungan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-calculator"></i> SAW - Perhitungan & Ranking</h2>
    <form action="{{ route('saw.hitung') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-primary" onclick="return confirm('Yakin ingin menghitung ulang? Data ranking lama akan dihapus.')">
            <i class="bi bi-calculator"></i> Hitung SAW
        </button>
    </form>
</div>

@if(session('saw_result'))
<div class="alert alert-success">
    <h5>Perhitungan Berhasil!</h5>
    <p>Total UKM yang dihitung: {{ count(session('saw_result')) }}</p>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h5>Hasil Ranking SAW</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Ranking</th>
                        <th>Kode</th>
                        <th>Nama UKM</th>
                        <th>Nilai Preferensi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rankings as $ranking)
                        <tr>
                            <td>
                                @if($ranking->ranking == 1)
                                    <span class="badge bg-warning text-dark">#{{ $ranking->ranking }}</span>
                                @elseif($ranking->ranking <= 3)
                                    <span class="badge bg-success">#{{ $ranking->ranking }}</span>
                                @else
                                    <span class="badge bg-secondary">#{{ $ranking->ranking }}</span>
                                @endif
                            </td>
                            <td>{{ $ranking->ukm->kode }}</td>
                            <td>{{ $ranking->ukm->nama }}</td>
                            <td><strong>{{ number_format($ranking->nilai_preferensi, 6) }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada hasil perhitungan. Klik tombol "Hitung SAW" untuk memulai perhitungan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection








