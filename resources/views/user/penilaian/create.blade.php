@extends('layouts.user-auth')

@section('title', 'Input Penilaian Pribadi - ' . $ukm->nama)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-plus-circle"></i> Input Penilaian Pribadi: {{ $ukm->kode }} - {{ $ukm->nama }}</h2>
    <a href="{{ route('user.penilaian.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('user.penilaian.store') }}" method="POST" id="penilaianForm">
            @csrf
            <input type="hidden" name="ukm_id" value="{{ $ukm->id }}">
            
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                <strong>Petunjuk:</strong> Isi semua kriteria (C1, C2, C3, C4) untuk UKM ini sesuai preferensi pribadi Anda. 
                Penilaian ini adalah preferensi pribadi Anda, berbeda dengan penilaian admin untuk perhitungan SAW.
                Nilai akan otomatis terisi saat memilih Sub Kriteria, tapi bisa diubah manual sesuai kebutuhan.
            </div>

            @foreach($kriterias as $kriteria)
                @php
                    $existingPenilaian = $existingPenilaians[$kriteria->id] ?? null;
                    $subKriteriasForKriteria = $subKriterias[$kriteria->id] ?? collect();
                    $maxNilai = $subKriteriasForKriteria->max('nilai') ?? 0;
                @endphp
                
                <div class="card mb-3 border-primary">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-star"></i> {{ $kriteria->kode }} - {{ $kriteria->nama }}
                            <small class="float-end">Max: {{ number_format($maxNilai, 2) }}</small>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="sub_kriteria_{{ $kriteria->id }}" class="form-label">
                                    Sub Kriteria <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" 
                                        id="sub_kriteria_{{ $kriteria->id }}" 
                                        name="kriteria[{{ $kriteria->id }}][sub_kriteria_id]" 
                                        required
                                        data-kriteria-id="{{ $kriteria->id }}"
                                        data-max-nilai="{{ $maxNilai }}">
                                    <option value="">Pilih Sub Kriteria</option>
                                    @foreach($subKriteriasForKriteria as $subKriteria)
                                        <option value="{{ $subKriteria->id }}" 
                                                data-nilai="{{ $subKriteria->nilai }}"
                                                {{ $existingPenilaian && $existingPenilaian->sub_kriteria_id == $subKriteria->id ? 'selected' : '' }}>
                                            {{ $subKriteria->nama }} (Nilai: {{ $subKriteria->nilai }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="nilai_{{ $kriteria->id }}" class="form-label">
                                    Nilai 
                                    <small class="text-muted">(Otomatis dari Sub Kriteria, bisa diubah)</small>
                                </label>
                                <input type="number" 
                                       step="0.01" 
                                       class="form-control nilai-input" 
                                       id="nilai_{{ $kriteria->id }}" 
                                       name="kriteria[{{ $kriteria->id }}][nilai]" 
                                       value="{{ $existingPenilaian ? $existingPenilaian->nilai : '' }}"
                                       min="0"
                                       max="{{ $maxNilai }}"
                                       data-kriteria-id="{{ $kriteria->id }}">
                                <input type="hidden" name="kriteria[{{ $kriteria->id }}][kriteria_id]" value="{{ $kriteria->id }}">
                                <small class="form-text text-muted">
                                    Maksimal: {{ number_format($maxNilai, 2) }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-save"></i> Simpan Semua Penilaian Pribadi
                </button>
            </div>
        </form>
    </div>
</div>

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle perubahan sub kriteria untuk auto-fill nilai
        document.querySelectorAll('[id^="sub_kriteria_"]').forEach(function(select) {
            select.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const nilai = selectedOption.getAttribute('data-nilai');
                const kriteriaId = this.getAttribute('data-kriteria-id');
                const nilaiInput = document.getElementById('nilai_' + kriteriaId);
                
                if (nilai && nilaiInput) {
                    nilaiInput.value = nilai;
                }
            });
        });

        // Validasi form sebelum submit
        document.getElementById('penilaianForm').addEventListener('submit', function(e) {
            let isValid = true;
            let errorMessages = [];

            // Cek semua kriteria sudah dipilih
            document.querySelectorAll('[id^="sub_kriteria_"]').forEach(function(select) {
                if (!select.value) {
                    isValid = false;
                    const kriteriaName = select.closest('.card-header').textContent.trim();
                    errorMessages.push('Sub Kriteria untuk ' + kriteriaName + ' belum dipilih');
                }
            });

            // Cek nilai tidak melebihi max
            document.querySelectorAll('.nilai-input').forEach(function(input) {
                const maxNilai = parseFloat(input.getAttribute('max'));
                const nilai = parseFloat(input.value);
                
                if (input.value && nilai > maxNilai) {
                    isValid = false;
                    const kriteriaId = input.getAttribute('data-kriteria-id');
                    const kriteriaCard = input.closest('.card');
                    const kriteriaName = kriteriaCard.querySelector('.card-header').textContent.trim();
                    errorMessages.push('Nilai untuk ' + kriteriaName + ' melebihi maksimal (' + maxNilai + ')');
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Mohon perbaiki kesalahan berikut:\n\n' + errorMessages.join('\n'));
                return false;
            }
        });
    });
</script>
@endsection
@endsection







