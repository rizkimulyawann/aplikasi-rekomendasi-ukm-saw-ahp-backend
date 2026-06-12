@extends('layouts.app')

@section('title', 'Sub Kriteria')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-list-nested"></i> Data Sub Kriteria</h2>
    <a href="{{ route('sub-kriteria.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Sub Kriteria
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kriteria</th>
                        <th>Nama</th>
                        <th>Nilai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subKriterias as $sub)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $sub->kriteria->nama }}</td>
                            <td>{{ $sub->nama }}</td>
                            <td>{{ number_format($sub->nilai, 2) }}</td>
                            <td>
                                <a href="{{ route('sub-kriteria.edit', $sub->id) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('sub-kriteria.destroy', $sub->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection








