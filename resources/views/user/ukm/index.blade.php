@extends('layouts.user-auth')

@section('title', 'Daftar UKM')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-building"></i> Daftar UKM</h2>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-body">
        @if($ukms->count() > 0)
            <div class="row">
                @foreach($ukms as $ukm)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-building"></i> {{ $ukm->nama }}
                                </h5>
                                <p class="text-muted mb-2">
                                    <small>Kode: {{ $ukm->kode }}</small>
                                </p>
                                @if($ukm->deskripsi)
                                    <p class="card-text">
                                        <small>{{ Str::limit($ukm->deskripsi, 100) }}</small>
                                    </p>
                                @endif
                                <a href="{{ route('user.ukm.show', $ukm->id) }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-eye"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                <h4 class="mt-3">Belum Ada UKM</h4>
                <p class="text-muted">Hubungi admin untuk menambahkan UKM.</p>
            </div>
        @endif
    </div>
</div>
@endsection
