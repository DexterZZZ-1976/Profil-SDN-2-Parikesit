<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    // Halaman Publik: Menampilkan Semua Guru
    public function index()
    {
        $gurus = Guru::all();
        return view('guru', compact('gurus'));
    }

    // Halaman Publik: Menampilkan Detail 1 Guru
    public function show($id)
    {
        $guru = Guru::findOrFail($id);
        return view('guru-detail', compact('guru'));
    }

    // Halaman Admin: Daftar Guru (Diubah ke guru-data)
    public function adminIndex()
    {
        $gurus = Guru::latest()->paginate(10);
        return view('admin.guru-data', compact('gurus'));
    }

    public function create()
    {
        return view('admin.guru-create');
    }

    public function store(Request $request)
    {
        $data = $request->except(['_token', 'foto', 'tugas_kelas', 'tugas_peran', 'tugas_ta']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('guru', 'public');
        }

        $tugas = [];
        if ($request->tugas_kelas) {
            foreach ($request->tugas_kelas as $index => $kelas) {
                if ($kelas) { 
                    $tugas[] = [
                        'kelas' => $kelas,
                        'peran' => $request->tugas_peran[$index] ?? '',
                        'ta' => $request->tugas_ta[$index] ?? ''
                    ];
                }
            }
        }
        $data['tugas_akademik'] = $tugas;

        Guru::create($data);
        return redirect('/admin/guru')->with('success', 'Data guru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        return view('admin.guru-edit', compact('guru'));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);
        $data = $request->except(['_token', '_method', 'foto', 'tugas_kelas', 'tugas_peran', 'tugas_ta']);

        if ($request->hasFile('foto')) {
            if ($guru->foto && Storage::disk('public')->exists($guru->foto)) {
                Storage::disk('public')->delete($guru->foto);
            }
            $data['foto'] = $request->file('foto')->store('guru', 'public');
        }

        $tugas = [];
        if ($request->tugas_kelas) {
            foreach ($request->tugas_kelas as $index => $kelas) {
                if ($kelas) {
                    $tugas[] = [
                        'kelas' => $kelas,
                        'peran' => $request->tugas_peran[$index] ?? '',
                        'ta' => $request->tugas_ta[$index] ?? ''
                    ];
                }
            }
        }
        $data['tugas_akademik'] = $tugas;

        $guru->update($data);
        return redirect('/admin/guru')->with('success', 'Data guru berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        if ($guru->foto && Storage::disk('public')->exists($guru->foto)) {
            Storage::disk('public')->delete($guru->foto);
        }
        $guru->delete();
        return redirect('/admin/guru')->with('success', 'Data guru berhasil dihapus!');
    }
}