@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-list-check"></i> Kriteria</h5>
                <h2>{{ $stats['kriteria'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-building"></i> UKM</h5>
                <h2>{{ $stats['ukm'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-clipboard-data"></i> Penilaian</h5>
                <h2>{{ $stats['penilaian'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-trophy"></i> Ranking</h5>
                <h2>{{ $stats['ranking'] }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Quick Actions</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <a href="{{ route('kriteria.create') }}" class="btn btn-primary w-100">
                    <i class="bi bi-plus-circle"></i> Tambah Kriteria
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="{{ route('ukm.create') }}" class="btn btn-success w-100">
                    <i class="bi bi-plus-circle"></i> Tambah UKM
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="{{ route('penilaian.create') }}" class="btn btn-info w-100">
                    <i class="bi bi-plus-circle"></i> Input Penilaian
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="{{ route('ahp.index') }}" class="btn btn-warning w-100">
                    <i class="bi bi-sliders"></i> Atur Bobot AHP
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="{{ route('saw.index') }}" class="btn btn-danger w-100">
                    <i class="bi bi-calculator"></i> Hitung SAW
                </a>
            </div>
        </div>
    </div>
</div>
@endsection








