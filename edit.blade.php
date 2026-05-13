@extends('layout')

@section('content')

<div class="container mt-5">
    <h2>Edit Mahasiswa</h2>
    <hr>

    {{-- 1. Menampilkan Pesan Validasi (Penting agar tahu jika ada data yang salah input) --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Periksa kembali: pastikan route 'mahasiswa.update' sudah terdaftar di web.php --}}
    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">

        @csrf
        @method('PUT') {{-- Laravel memerlukan ini untuk spoofing method PUT pada update --}}

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text"
                   name="nama"
                   class="form-control @error('nama_lengkap') is-invalid @enderror"
                   value="{{ old('nama_lengkap', $mahasiswa->nama_lengkap) }}" 
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text"
                   name="nim"
                   class="form-control @error('nim') is-invalid @enderror"
                   value="{{ old('nim', $mahasiswa->nim) }}" 
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Program Studi</label>
            <input type="text"
                   name="program_studi"
                   class="form-control @error('program_studi') is-invalid @enderror"
                   value="{{ old('program_studi', $mahasiswa->program_studi) }}" 
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Angkatan</label>
            <input type="number"
                   name="angkatan"
                   class="form-control @error('angkatan') is-invalid @enderror"
                   value="{{ old('angkatan', $mahasiswa->angkatan) }}" 
                   required>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success">Update Data</button>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

    </form>
</div>

@endsection