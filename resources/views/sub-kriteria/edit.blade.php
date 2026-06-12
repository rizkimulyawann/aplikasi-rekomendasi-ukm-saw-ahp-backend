@extends('layouts.app')

@section('title', 'Edit Sub Kriteria')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil"></i> Edit Sub Kriteria</h2>
    <a href="{{ route('sub-kriteria.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('sub-kriteria.update', $subKriteria->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="kriteria_id" class="form-label">Kriteria</label>
                <select class="form-select" id="kriteria_id" name="kriteria_id" required>
                    <option value="">Pilih Kriteria</option>
                    @foreach($kriterias as $kriteria)
                        <option value="{{ $kriteria->id }}" {{ old('kriteria_id', $subKriteria->kriteria_id) == $kriteria->id ? 'selected' : '' }}>
                            {{ $kriteria->kode }} - {{ $kriteria->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Sub Kriteria</label>
                <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $subKriteria->nama) }}" required>
            </div>
            <div class="mb-3">
                <label for="nilai" class="form-label">Nilai</label>
                <input type="number" step="0.01" class="form-control" id="nilai" name="nilai" value="{{ old('nilai', $subKriteria->nilai) }}" required>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update
            </button>
        </form>
    </div>
</div>
@endsection








