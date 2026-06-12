@extends('layouts.user-auth')

@section('title', 'Preferensi AHP')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-sliders"></i> Preferensi AHP</h2>
</div>

<style>
    .ahp-scale {
        display: inline-flex;
        flex-wrap: nowrap;
    }
    .ahp-scale .btn {
        min-width: 32px;
        padding-left: 0;
        padding-right: 0;
    }
</style>

<div class="card mb-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi</h5>
    </div>
    <div class="card-body">
        <p class="mb-2">Isi perbandingan antar kriteria untuk menentukan bobot preferensi kamu (AHP).</p>
        @if($profile)
            <div>
                <strong>CR:</strong> {{ number_format($profile->cr ?? 0, 4) }}
                @if(($profile->cr ?? 0) <= 0.1)
                    <span class="badge bg-success ms-2">Konsisten</span>
                @else
                    <span class="badge bg-warning text-dark ms-2">Kurang Konsisten</span>
                @endif
            </div>
            <div class="text-muted mt-2">
                CR (Consistency Ratio) dihitung otomatis saat kamu klik tombol <strong>Simpan &amp; Cek Konsistensi</strong>.
            </div>
        @else
            <div class="text-muted">
                Klik <strong>Simpan &amp; Cek Konsistensi</strong> untuk menghitung bobot dan menampilkan nilai CR.
            </div>
        @endif
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-ui-checks"></i> Perbandingan Kriteria</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('user.ahp.store') }}">
            @csrf

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Kriteria 1</th>
                            <th style="width: 460px;">Nilai</th>
                            <th>Kriteria 2</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i = 0; $i < count($kriterias); $i++)
                            @for($j = $i + 1; $j < count($kriterias); $j++)
                                @php
                                    $k1 = $kriterias[$i];
                                    $k2 = $kriterias[$j];
                                    $val = $selected[$k1->id][$k2->id] ?? '1.000000';

                                    $scale = [
                                        '9.000000' => '9',
                                        '8.000000' => '8',
                                        '7.000000' => '7',
                                        '6.000000' => '6',
                                        '5.000000' => '5',
                                        '4.000000' => '4',
                                        '3.000000' => '3',
                                        '2.000000' => '2',
                                        '1.000000' => '1',
                                        '0.500000' => '2',
                                        '0.333333' => '3',
                                        '0.250000' => '4',
                                        '0.200000' => '5',
                                        '0.166667' => '6',
                                        '0.142857' => '7',
                                        '0.125000' => '8',
                                        '0.111111' => '9',
                                    ];
                                @endphp
                                <tr>
                                    <td>
                                        <strong>{{ $k1->kode }}</strong> - {{ $k1->nama }}
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm ahp-scale" role="group" aria-label="Skala perbandingan">
                                            @foreach($scale as $value => $label)
                                                @php
                                                    $id = 'cmp-' . $k1->id . '-' . $k2->id . '-' . str_replace('.', '-', $value);
                                                    $btnClass = $label === '1' ? 'btn-outline-dark' : 'btn-outline-success';
                                                @endphp
                                                <input type="radio" class="btn-check" name="comparisons[{{ $k1->id }}][{{ $k2->id }}]" id="{{ $id }}" value="{{ $value }}" autocomplete="off" {{ $val === $value ? 'checked' : '' }} required>
                                                <label class="btn {{ $btnClass }}" for="{{ $id }}">{{ $label }}</label>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td>
                                        <strong>{{ $k2->kode }}</strong> - {{ $k2->nama }}
                                    </td>
                                </tr>
                            @endfor
                        @endfor
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan &amp; Cek Konsistensi
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Bobot Preferensi</h5>
    </div>
    <div class="card-body">
        @if($weights->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Kriteria</th>
                            <th style="width: 140px;">Bobot</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kriterias as $k)
                            @php
                                $w = $weights[$k->id]->weight ?? null;
                            @endphp
                            <tr>
                                <td><strong>{{ $k->kode }}</strong> - {{ $k->nama }}</td>
                                <td>
                                    @if($w !== null)
                                        <span class="badge bg-primary">{{ number_format($w, 6) }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-muted">Belum ada bobot preferensi. Silakan isi perbandingan terlebih dahulu.</div>
        @endif
    </div>
</div>
@endsection
