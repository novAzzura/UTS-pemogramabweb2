@extends('layout')

@section('content')

<h2>Tambah Mahasiswa</h2>

@if ($errors->any())

<div class="alert alert-danger">

    <ul>
        @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach
    </ul>

</div>

@endif

<form action="{{ route('mahasiswa.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label>Nama Lengkap</label>

        <input type="text"
               name="nama"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>NIM</label>

        <input type="text"
               name="nim"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Program Studi</label>

        <input type="text"
               name="program_studi"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Angkatan</label>

        <input type="number"
               name="angkatan"
               class="form-control">
    </div>

    <button class="btn btn-success">
        Simpan
    </button>

</form>

@endsection