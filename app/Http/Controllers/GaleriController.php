<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    // ===================================
    // HALAMAN PUBLIK
    // ===================================
    public function galeriUtama()
    {
        $prestasis = Prestasi::latest()->take(3)->get();
        $kegiatans = Kegiatan::latest()->take(5)->get();
        return view('galeri', compact('prestasis', 'kegiatans'));
    }

    public function prestasi()
    {
        $prestasis = Prestasi::latest()->get();
        return view('prestasi', compact('prestasis'));
    }

    public function kegiatan()
    {
        $kegiatans = Kegiatan::latest()->get();
        return view('kegiatan', compact('kegiatans'));
    }

    // ===================================
    // HALAMAN ADMIN - PRESTASI
    // ===================================
    
    // Menampilkan daftar prestasi
    public function adminPrestasi()
    {
        $prestasis = Prestasi::latest()->get();
        return view('admin.prestasi-edit', compact('prestasis'));
    }

    // Menampilkan form tambah prestasi
    public function createPrestasi()
    {
        return view('admin.prestasi-create');
    }

    // Menyimpan data prestasi baru
    public function storePrestasi(Request $request)
    {
        $request->validate([
            'judul_prestasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $fotoPath = $request->file('foto')->store('prestasi_fotos', 'public');

        Prestasi::create([
            'judul_prestasi' => $request->judul_prestasi,
            'deskripsi' => $request->deskripsi,
            'foto' => $fotoPath,
        ]);

        return redirect('/admin/prestasi')->with('success', 'Data Prestasi berhasil ditambahkan.');
    }

    // Menghapus data prestasi
    public function destroyPrestasi($id)
    {
        $prestasi = Prestasi::findOrFail($id);
        
        // Hapus foto dari storage
        if(Storage::disk('public')->exists($prestasi->foto)){
            Storage::disk('public')->delete($prestasi->foto);
        }
        
        $prestasi->delete();
        return redirect('/admin/prestasi')->with('success', 'Data Prestasi berhasil dihapus.');
    }

    // ===================================
    // HALAMAN ADMIN - KEGIATAN
    // ===================================
    
    // Menampilkan daftar kegiatan
    public function adminKegiatan()
    {
        $kegiatans = Kegiatan::latest()->get();
        return view('admin.kegiatan-edit', compact('kegiatans'));
    }

    // Menampilkan form tambah kegiatan
    public function createKegiatan()
    {
        return view('admin.kegiatan-create');
    }

    // Menyimpan data kegiatan baru
    public function storeKegiatan(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255', // Sesuaikan jika nama kolomnya "judul_kegiatan"
            'deskripsi' => 'required|string',
            'foto' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $fotoPath = $request->file('foto')->store('kegiatan_fotos', 'public');

        Kegiatan::create([
            'nama_kegiatan' => $request->nama_kegiatan, // Sesuaikan dengan database
            'deskripsi' => $request->deskripsi,
            'foto' => $fotoPath,
        ]);

        return redirect('/admin/kegiatan')->with('success', 'Data Kegiatan berhasil ditambahkan.');
    }

    // Menghapus data kegiatan
    public function destroyKegiatan($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        
        // Hapus foto dari storage
        if(Storage::disk('public')->exists($kegiatan->foto)){
            Storage::disk('public')->delete($kegiatan->foto);
        }
        
        $kegiatan->delete();
        return redirect('/admin/kegiatan')->with('success', 'Data Kegiatan berhasil dihapus.');
    }

    // ===================================
    // PROSES EDIT & UPDATE PRESTASI
    // ===================================

    // Menampilkan form edit prestasi dengan data lama
    public function editPrestasi($id)
    {
        $prestasi = Prestasi::findOrFail($id);
        return view('admin.prestasi-form-edit', compact('prestasi'));
    }

    // Memproses update data prestasi
    public function updatePrestasi(Request $request, $id)
    {
        $prestasi = Prestasi::findOrFail($id);

        $request->validate([
            'judul_prestasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // nullable karena foto tidak wajib diganti
        ]);

        // Jika admin mengupload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama dari storage
            if ($prestasi->foto && Storage::disk('public')->exists($prestasi->foto)) {
                Storage::disk('public')->delete($prestasi->foto);
            }
            // Simpan foto baru
            $fotoPath = $request->file('foto')->store('prestasi_fotos', 'public');
            $prestasi->foto = $fotoPath;
        }

        $prestasi->judul_prestasi = $request->judul_prestasi;
        $prestasi->deskripsi = $request->deskripsi;
        $prestasi->save();

        return redirect('/admin/prestasi')->with('success', 'Data Prestasi berhasil diperbarui.');
    }

    // ===================================
    // PROSES EDIT & UPDATE KEGIATAN
    // ===================================

    // Menampilkan form edit kegiatan dengan data lama
    public function editKegiatan($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        return view('admin.kegiatan-form-edit', compact('kegiatan'));
    }

    // Memproses update data kegiatan
    public function updateKegiatan(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Jika admin mengupload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama dari storage
            if ($kegiatan->foto && Storage::disk('public')->exists($kegiatan->foto)) {
                Storage::disk('public')->delete($kegiatan->foto);
            }
            // Simpan foto baru
            $fotoPath = $request->file('foto')->store('kegiatan_fotos', 'public');
            $kegiatan->foto = $fotoPath;
        }

        $kegiatan->nama_kegiatan = $request->nama_kegiatan;
        $kegiatan->deskripsi = $request->deskripsi;
        $kegiatan->save();

        return redirect('/admin/kegiatan')->with('success', 'Data Kegiatan berhasil diperbarui.');
    }
}