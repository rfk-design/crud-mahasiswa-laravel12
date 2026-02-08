@extends('layouts.app')

@section('content')

<!-- Statistik -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <small class="text-muted">Total Mahasiswa</small>
                <h3 class="fw-bold mb-0">{{ $mahasiswas->count() }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Data -->
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0">Data Mahasiswa</h5>
            <a
                href="{{ route('mahasiswa.create') }}"
                class="btn btn-primary btn-sm rounded-pill"
            >
                + Tambah
            </a>
        </div>

        <table class="table align-middle">
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Mata Kuliah</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mahasiswas as $m)
                    <tr>
                        <td class="fw-semibold">{{ $m->nim }}</td>
                        <td>{{ $m->nama }}</td>
                        <td>
                            <span class="badge bg-light text-dark">
                                {{ $m->kelas }}
                            </span>
                        </td>
                        <td>{{ $m->matakuliah }}</td>
                        <td class="text-end">
                            <a
                                href="{{ route('mahasiswa.edit', $m->nim) }}"
                                class="action-btn text-primary"
                                title="Edit"
                            >
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form
                                action="{{ route('mahasiswa.destroy', $m->nim) }}"
                                method="POST"
                                class="d-inline"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="action-btn text-danger border-0 bg-transparent"
                                    title="Hapus"
                                    onclick="return confirm('Hapus data ini?')"
                                >
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
