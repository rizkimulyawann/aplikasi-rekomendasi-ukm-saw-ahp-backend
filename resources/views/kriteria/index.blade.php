@extends('layouts.app')

@section('title', 'Kriteria')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-list-check"></i> Data Kriteria</h2>
    <a href="{{ route('kriteria.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Kriteria
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Tipe</th>
                        <th>Bobot</th>
                        <th>Sub Kriteria</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kriterias as $kriteria)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $kriteria->kode }}</td>
                            <td>{{ $kriteria->nama }}</td>
                            <td>
                                <span class="badge bg-{{ $kriteria->tipe == 'benefit' ? 'success' : 'danger' }}">
                                    {{ $kriteria->tipe }}
                                </span>
                            </td>
                            <td>{{ number_format($kriteria->bobot, 3) }}</td>
                            <td>{{ $kriteria->subKriteria->count() }} item</td>
                            <td>
                                <a href="{{ route('kriteria.edit', $kriteria->id) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('kriteria.destroy', $kriteria->id) }}" method="POST" class="d-inline">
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
                            <td colspan="7" class="text-center">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection








