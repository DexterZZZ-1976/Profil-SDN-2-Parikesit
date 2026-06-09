<?php
namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KontakController extends Controller
{
    // Halaman Publik
    public function index()
    {
        $kontak = Kontak::first() ?? new Kontak(); // Ambil data, jika kosong buat instance baru
        return view('kontak', compact('kontak'));
    }

    // Halaman Admin
    public function edit()
    {
        $kontak = Kontak::first() ?? new Kontak();
        return view('admin.kontak-edit', compact('kontak'));
    }

    // Update Data Kontak
    public function update(Request $request)
    {
        $kontak = Kontak::first() ?? new Kontak();

        if ($request->hasFile('map_image')) {
            if ($kontak->map_image && Storage::disk('public')->exists($kontak->map_image)) {
                Storage::disk('public')->delete($kontak->map_image);
            }
            $kontak->map_image = $request->file('map_image')->store('kontak_images', 'public');
        }

        $kontak->fill($request->except('map_image'));
        $kontak->save();

        return back()->with('success', 'Informasi Kontak berhasil diperbarui!');
    }
}