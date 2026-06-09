<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\HeaderFasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FasilitasController extends Controller
{
    // ==========================================
    // HALAMAN PUBLIK
    // ==========================================
    public function publicIndex()
    {
        $fasilitas = Fasilitas::all();
        $header = HeaderFasilitas::first(); // Ambil data header pertama

        return view('fasilitas', compact('fasilitas', 'header'));
    }

    // ==========================================
    // HALAMAN ADMIN
    // ==========================================
    
    // Tampilkan tabel manajemen fasilitas
    public function index()
    {
        $fasilitas = Fasilitas::all();
        $header = HeaderFasilitas::first();

        return view('admin.fasilitas-edit', compact('fasilitas', 'header'));
    }

    // Tampilkan form tambah
    public function create()
    {
        return view('admin.fasilitas-create');
    }

    // Simpan fasilitas baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'deskripsi_fasilitas' => 'required|string',
            'foto_fasilitas' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload Gambar
        $fotoPath = $request->file('foto_fasilitas')->store('fasilitas', 'public');

        Fasilitas::create([
            'nama_fasilitas' => $request->nama_fasilitas,
            'deskripsi_fasilitas' => $request->deskripsi_fasilitas,
            'foto_fasilitas' => $fotoPath,
        ]);

        return redirect('/admin/fasilitas-edit')->with('success', 'Fasilitas berhasil ditambahkan!');
    }

    // Tampilkan form edit fasilitas spesifik
    public function edit($id)
    {
        $fasilitas = Fasilitas::findOrFail($id);
        return view('admin.fasilitas-edit-detail', compact('fasilitas'));
    }

    // Update data fasilitas
    public function update(Request $request, $id)
    {
        $fasilitas = Fasilitas::findOrFail($id);

        $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'deskripsi_fasilitas' => 'required|string',
            'foto_fasilitas' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Jika user upload foto baru
        if ($request->hasFile('foto_fasilitas')) {
            // Hapus foto lama
            if (Storage::disk('public')->exists($fasilitas->foto_fasilitas)) {
                Storage::disk('public')->delete($fasilitas->foto_fasilitas);
            }
            // Simpan foto baru
            $fotoPath = $request->file('foto_fasilitas')->store('fasilitas', 'public');
            $fasilitas->foto_fasilitas = $fotoPath;
        }

        $fasilitas->nama_fasilitas = $request->nama_fasilitas;
        $fasilitas->deskripsi_fasilitas = $request->deskripsi_fasilitas;
        $fasilitas->save();

        return redirect('/admin/fasilitas-edit')->with('success', 'Data fasilitas berhasil diperbarui!');
    }

    // Hapus data fasilitas
    public function destroy($id)
    {
        $fasilitas = Fasilitas::findOrFail($id);
        
        // Hapus file gambar dari storage
        if (Storage::disk('public')->exists($fasilitas->foto_fasilitas)) {
            Storage::disk('public')->delete($fasilitas->foto_fasilitas);
        }

        $fasilitas->delete();

        return redirect('/admin/fasilitas-edit')->with('success', 'Fasilitas berhasil dihapus!');
    }

    // Update HANYA foto dari halaman tabel (Quick Edit)
    public function updateFoto(Request $request, $id)
    {
        $request->validate([
            'foto_fasilitas' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fasilitas = Fasilitas::findOrFail($id);

        // Hapus foto lama
        if (Storage::disk('public')->exists($fasilitas->foto_fasilitas)) {
            Storage::disk('public')->delete($fasilitas->foto_fasilitas);
        }

        // Simpan foto baru
        $fotoPath = $request->file('foto_fasilitas')->store('fasilitas', 'public');
        $fasilitas->update(['foto_fasilitas' => $fotoPath]);

        return redirect('/admin/fasilitas-edit')->with('success', 'Foto fasilitas berhasil diganti!');
    }

    // Update teks header
    public function updateHeader(Request $request)
    {
        $request->validate([
            'judul_halaman' => 'required|string|max:255',
            'deskripsi_halaman' => 'required|string',
        ]);

        // Cek apakah data header sudah ada. Jika belum, buat baru (firstOrCreate)
        $header = HeaderFasilitas::first() ?? new HeaderFasilitas();
        $header->judul_halaman = $request->judul_halaman;
        $header->deskripsi_halaman = $request->deskripsi_halaman;
        $header->save();

        return redirect('/admin/fasilitas-edit')->with('success', 'Teks pembuka halaman berhasil diperbarui!');
    }
}