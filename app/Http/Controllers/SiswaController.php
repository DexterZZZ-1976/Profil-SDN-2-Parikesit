<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    // HALAMAN PUBLIK SISWA
    public function publicIndex()
    {
        $siswas = Siswa::where('status', 'Aktif')->get();

        return view('siswa', compact('siswas'));
    }

    // HALAMAN ADMIN DATA SISWA
    public function index()
    {
        $siswas = Siswa::all();

        return view('admin.siswa-data', compact('siswas'));
    }

    // FORM TAMBAH SISWA
    public function create()
    {
        return view('admin.siswa-create');
    }

    // SIMPAN DATA SISWA
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nisn' => 'required|unique:siswas,nisn',
            'jk' => 'required',
            'tempat_lahir' => 'required',
            'tgl_lahir' => 'required',
            'agama' => 'required',
            'alamat' => 'required',
            'kelas' => 'required',
            'tahun_masuk' => 'required',
        ]);

        Siswa::create($request->all());

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);

        return view('admin.siswa-edit', compact('siswa'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $siswa->update($request->all());

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        Siswa::findOrFail($id)->delete();

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data berhasil dihapus');
    }

    public function show($id)
    {
        $siswa = Siswa::findOrFail($id);

        return view('siswa-detail', compact('siswa'));
    }
}