<?php

namespace App\Http\Controllers;

use App\Models\modelMahasiswa;
use Illuminate\Http\Request;


class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = modelMahasiswa::all();

        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
         $request->validate([
            'nama' => 'required',
            'nim' => [
                'required',
                'unique:model_mahasiswas,nim',
                'regex:/^[A-Za-z0-9]+$/'
            ],
            'program_studi' => 'required',
            'angkatan' => 'required|digits:4|integer|min:2000'
        ]);

        modelMahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'program_studi' => $request->program_studi,
            'angkatan' => $request->angkatan
        ]);

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $mahasiswa = modelMahasiswa::findOrFail($id);

        return view('mahasiswa.show', compact('mahasiswa'));
    }

    
    public function edit(string $id)
    {
        $mahasiswa = modelMahasiswa::findOrFail($id);

        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => [
                'required',
                'unique:model_mahasiswas,nim,' . $id,
                'regex:/^[A-Za-z0-9]+$/'
            ],
            'program_studi' => 'required',
            'angkatan' => 'required|digits:4|integer|min:2000'
        ]);

        $mahasiswa = modelMahasiswa::findOrFail($id);
        $mahasiswa->update([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'program_studi' => $request->program_studi,
            'angkatan' => $request->angkatan
        ]);

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $mahasiswa = modelMahasiswa::findOrFail($id);

        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil dihapus');
    }
}
