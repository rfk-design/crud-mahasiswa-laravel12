@extends('layouts.app')

@section('content')

<form
    method="POST"
    action="{{ route('mahasiswa.update', $mahasiswa->nim) }}"
>
    @csrf
    @method('PUT')

    <input
        class="form-control mb-2"
        value="{{ $mahasiswa->nim }}"
        disabled
    >

    <input
        name="nama"
        class="form-control mb-2"
        value="{{ $mahasiswa->nama }}"
    >

    <input
        name="kelas"
        class="form-control mb-2"
        value="{{ $mahasiswa->kelas }}"
    >

    <input
        name="matakuliah"
        class="form-control mb-2"
        value="{{ $mahasiswa->matakuliah }}"
    >

    <button class="btn btn-primary">
        Update
    </button>
</form>

@endsection
