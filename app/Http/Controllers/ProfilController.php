<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profil;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    // Halaman Publik
    public function index()
    {
        $profil = Profil::first() ?? new Profil();
        return view('profil', compact('profil'));
    }

    // Halaman Edit Admin
    public function edit()
    {
        $profil = Profil::first() ?? new Profil();
        return view('admin.profil-edit', compact('profil'));
    }

    // Proses Simpan/Update
    public function update(Request $request)
    {
        $profil = Profil::first();
        if (!$profil) {
            $profil = new Profil();
        }

        $data = $request->except(['_token', '_method']);

        // Upload Foto Kepala Sekolah
        if ($request->hasFile('foto_kepsek')) {
            if ($profil->foto_kepsek && Storage::disk('public')->exists($profil->foto_kepsek)) {
                Storage::disk('public')->delete($profil->foto_kepsek);
            }
            $data['foto_kepsek'] = $request->file('foto_kepsek')->store('profil', 'public');
        }

        // Upload Gambar Struktur Organisasi
        if ($request->hasFile('gambar_struktur')) {
            if ($profil->gambar_struktur && Storage::disk('public')->exists($profil->gambar_struktur)) {
                Storage::disk('public')->delete($profil->gambar_struktur);
            }
            $data['gambar_struktur'] = $request->file('gambar_struktur')->store('profil', 'public');
        }

        $profil->fill($data)->save();

        return back()->with('success', 'Profil sekolah berhasil diperbarui!');
    }
}