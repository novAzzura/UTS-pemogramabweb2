@extends('layout')

@section('content')

<h2>Data Mahasiswa</h2>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<a href="{{ route('mahasiswa.create') }}"
   class="btn btn-primary mb-3">

    Tambah Mahasiswa

</a>

<table class="table table-bordered">

    <thead>

        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Program Studi</th>
            <th>Angkatan</th>
            <th width="250">Aksi</th>
        </tr>

    </thead>

    <tbody>

        @forelse($mahasiswa as $item)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $item->nama }}</td>

            <td>{{ $item->nim }}</td>

            <td>{{ $item->program_studi }}</td>

            <td>{{ $item->angkatan }}</td>

            <td>

              <a href="{{ route('mahasiswa.show', $item->id) }}"
                 class="btn btn-info btn-sm">

                    Detail

                </a>

                <a href="{{ route('mahasiswa.edit', $item->id) }}"
                   class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form action="{{ route('mahasiswa.destroy', $item->id) }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="6" class="text-center">
                Data mahasiswa belum ada
            </td>

        </tr>

        @endforelse

    </tbody>

</table>

@endsection