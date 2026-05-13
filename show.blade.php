@extends('layout')

@section('content')

<h2>Detail Mahasiswa</h2>

<div class="card">
    <div class="card-body">

        <p>
            <b>Nama:</b>
            {{ $mahasiswa->nama_lengkap }}
        </p>

        <p>
            <b>NIM:</b>
            {{ $mahasiswa->nim }}
        </p>

        <p>
            <b>Program Studi:</b>
            {{ $mahasiswa->program_studi }}
        </p>

        <p>
            <b>Angkatan:</b>
            {{ $mahasiswa->angkatan }}
        </p>

        <a href="{{ route('mahasiswa.index') }}"
           class="btn btn-primary">

            Kembali

        </a>

    </div>
</div>

@endsection