@extends('layouts.user-auth')

@section('title', 'Hasil Penilaian')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-clipboard-data"></i> Hasil Penilaian</h2>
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

    <div class="card">
        <div class="card-body">
            <p class="text-muted mb-3">
                <i class="bi bi-info-circle"></i> Berikut adalah hasil penilaian dari admin untuk setiap UKM.
            </p>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama UKM</th>
                            <th>Status Penilaian</th>
                            <th>Kriteria</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ukmsWithStatus as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $item['ukm']->kode }}</strong></td>
                                <td>{{ $item['ukm']->nama }}</td>
                                <td>
                                    @if($item['is_complete'])
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle"></i> Lengkap
                                        </span>
                                    @elseif($item['completed_kriteria'] > 0)
                                        <span class="badge bg-warning">
                                            <i class="bi bi-exclamation-circle"></i> Belum Lengkap
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-x-circle"></i> Belum Ada
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <small>
                                        {{ $item['completed_kriteria'] }} / {{ $item['total_kriteria'] }} Kriteria
                                    </small>
                                    @if($item['completed_kriteria'] > 0)
                                        <br>
                                        <small class="text-muted">
                                            @foreach($kriterias as $kriteria)
                                                @if(isset($item['penilaians'][$kriteria->id]))
                                                    <span class="badge bg-info">{{ $kriteria->kode }}</span>
                                                @endif
                                            @endforeach
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('user.ukm.show', $item['ukm']->id) }}" 
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> 
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    <i class="bi bi-inbox"></i> Belum ada UKM. 
                                    Hubungi admin untuk menambahkan UKM.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

