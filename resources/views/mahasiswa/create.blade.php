@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header fw-bold">
        Form Input Mahasiswa
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('mahasiswa.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">NIM</label>
                <input name="nim" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kelas</label>
                <input name="kelas" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Mata Kuliah</label>
                <input name="matakuliah" class="form-control" required>
            </div>

            <button class="btn btn-success">
                Simpan Data
            </button>
            <a
                href="{{ route('mahasiswa.index') }}"
                class="btn btn-secondary"
            >
                Kembali
            </a>
        </form>
    </div>
</div>

@endsection
