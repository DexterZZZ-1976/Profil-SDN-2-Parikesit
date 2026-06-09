<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beranda;
use Illuminate\Support\Facades\Storage; // Wajib ditambahkan untuk mengelola file

class BerandaController extends Controller
{
    public function index()
    {
        // Ambil data, jika kosong buat instance baru agar halaman pengunjung tidak error
        $beranda = Beranda::first() ?? new Beranda();

        return view('home', compact('beranda'));
    }

    public function edit()
    {
        $beranda = Beranda::first() ?? new Beranda();

        return view('admin.beranda-edit', compact('beranda'));
    }

    public function update(Request $request)
    {
        $beranda = Beranda::first();
        
        if (!$beranda) {
            $beranda = new Beranda(); // Buat baris baru di database jika belum ada
        }

        // Ambil semua input teks
        $data = $request->except(['_token', '_method']);

        // 1. Logika simpan gambar Background Hero
        if ($request->hasFile('hero_bg')) {
            // Hapus gambar lama jika sudah ada di storage
            if ($beranda->hero_bg && Storage::disk('public')->exists($beranda->hero_bg)) {
                Storage::disk('public')->delete($beranda->hero_bg);
            }
            // Simpan gambar baru ke folder 'storage/app/public/beranda'
            $data['hero_bg'] = $request->file('hero_bg')->store('beranda', 'public');
        }

        // 2. Logika simpan gambar Kepala Sekolah
        if ($request->hasFile('kepsek_img')) {
            // Hapus foto lama jika sudah ada
            if ($beranda->kepsek_img && Storage::disk('public')->exists($beranda->kepsek_img)) {
                Storage::disk('public')->delete($beranda->kepsek_img);
            }
            // Simpan foto baru ke folder 'storage/app/public/beranda'
            $data['kepsek_img'] = $request->file('kepsek_img')->store('beranda', 'public');
        }

        // Simpan semua data (teks + path gambar) ke database
        $beranda->fill($data)->save();

        return back()->with('success', 'Data beranda dan foto berhasil disimpan!');
    }
}