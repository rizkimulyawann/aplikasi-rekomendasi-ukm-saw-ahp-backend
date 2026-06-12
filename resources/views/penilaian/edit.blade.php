@extends('layouts.app')

@section('title', 'Edit Penilaian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil"></i> Edit Penilaian</h2>
    <a href="{{ route('penilaian.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('penilaian.update', $penilaian->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="ukm_id" class="form-label">UKM</label>
                <select class="form-select" id="ukm_id" name="ukm_id" required>
                    <option value="">Pilih UKM</option>
                    @foreach($ukms as $ukm)
                        <option value="{{ $ukm->id }}" {{ old('ukm_id', $penilaian->ukm_id) == $ukm->id ? 'selected' : '' }}>
                            {{ $ukm->kode }} - {{ $ukm->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="kriteria_id" class="form-label">Kriteria</label>
                <select class="form-select" id="kriteria_id" name="kriteria_id" required>
                    <option value="">Pilih Kriteria</option>
                    @foreach($kriterias as $kriteria)
                        <option value="{{ $kriteria->id }}" {{ old('kriteria_id', $penilaian->kriteria_id) == $kriteria->id ? 'selected' : '' }}>
                            {{ $kriteria->kode }} - {{ $kriteria->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="sub_kriteria_id" class="form-label">Sub Kriteria</label>
                <select class="form-select" id="sub_kriteria_id" name="sub_kriteria_id" required>
                    <option value="">Pilih Sub Kriteria</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="nilai" class="form-label">Nilai</label>
                <input type="number" step="0.01" class="form-control" id="nilai" name="nilai" value="{{ old('nilai', $penilaian->nilai) }}">
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update
            </button>
        </form>
    </div>
</div>

@section('scripts')
<script>
    const kriteriaSelect = document.getElementById('kriteria_id');
    const subKriteriaSelect = document.getElementById('sub_kriteria_id');
    const nilaiInput = document.getElementById('nilai');
    const subKriterias = @json($subKriterias);
    const currentSubKriteriaId = {{ $penilaian->sub_kriteria_id }};

    function loadSubKriterias() {
        const kriteriaId = kriteriaSelect.value;
        subKriteriaSelect.innerHTML = '<option value="">Pilih Sub Kriteria</option>';
        
        if (kriteriaId) {
            const filtered = subKriterias.filter(sk => sk.kriteria_id == kriteriaId);
            filtered.forEach(sk => {
                const option = document.createElement('option');
                option.value = sk.id;
                option.textContent = sk.nama + ' (Nilai: ' + sk.nilai + ')';
                if (sk.id == currentSubKriteriaId) {
                    option.selected = true;
                    nilaiInput.value = sk.nilai;
                }
                subKriteriaSelect.appendChild(option);
            });
        }
    }

    kriteriaSelect.addEventListener('change', loadSubKriterias);
    loadSubKriterias();

    subKriteriaSelect.addEventListener('change', function() {
        const subKriteriaId = this.value;
        if (subKriteriaId) {
            const selected = subKriterias.find(sk => sk.id == subKriteriaId);
            if (selected) {
                nilaiInput.value = selected.nilai;
            }
        }
    });
</script>
@endsection
@endsection








