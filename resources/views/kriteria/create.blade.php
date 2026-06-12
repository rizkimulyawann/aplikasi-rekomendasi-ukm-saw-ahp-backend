@extends('layouts.app')

@section('title', 'Tambah Kriteria')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-plus-circle"></i> Tambah Kriteria</h2>
    <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('kriteria.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="kode" class="form-label">Kode</label>
                <input type="text" class="form-control" id="kode" name="kode" value="{{ old('kode') }}" required>
            </div>
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Kriteria</label>
                <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama') }}" required>
            </div>
            <div class="mb-3">
                <label for="tipe" class="form-label">Tipe</label>
                <select class="form-select" id="tipe" name="tipe" required>
                    <option value="benefit" {{ old('tipe') == 'benefit' ? 'selected' : '' }}>Benefit</option>
                    <option value="cost" {{ old('tipe') == 'cost' ? 'selected' : '' }}>Cost</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="bobot" class="form-label">Bobot (Opsional)</label>
                <input type="number" step="0.001" class="form-control" id="bobot" name="bobot" value="{{ old('bobot') }}" min="0" max="1">
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan
            </button>
        </form>
    </div>
</div>
@endsection








