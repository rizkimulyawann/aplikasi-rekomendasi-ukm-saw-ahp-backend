@extends('layouts.user-auth')

@section('title', 'Bobot Kriteria')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-sliders"></i> Bobot Kriteria</h2>
</div>

<div class="card mb-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi</h5>
    </div>
    <div class="card-body">
        <p class="mb-1">Bobot kriteria ditentukan melalui proses AHP oleh admin.</p>
        <p class="mb-0">Total bobot saat ini: <strong>{{ number_format($totalBobot, 3) }}</strong></p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($kriterias->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th style="width: 120px;">Kode</th>
                            <th>Nama Kriteria</th>
                            <th style="width: 160px;">Bobot</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kriterias as $kriteria)
                            <tr>
                                <td><strong>{{ $kriteria->kode }}</strong></td>
                                <td>{{ $kriteria->nama }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ number_format($kriteria->bobot, 3) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                <h4 class="mt-3">Belum Ada Kriteria</h4>
                <p class="text-muted">Hubungi admin untuk menambahkan kriteria.</p>
            </div>
        @endif
    </div>
</div>
@endsection
