<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PengaturanController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user() ?? User::first(); 
        
        // Jika database users masih benar-benar kosong, buat instance baru agar form tidak error
        if (!$user) {
            $user = new User([
                'name' => 'Admin Utama',
                'email' => 'admin@sdn2parikesit.sch.id',
                'jabatan' => 'Super Administrator'
            ]);
        }

        return view('admin.pengaturan', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user() ?? User::first();

        // Antisipasi jika database benar-benar kosong (Belum ada user sama sekali)
        if (!$user) {
            $user = new User();
            // Berikan password default karena database mewajibkan kolom password terisi
            $user->password = Hash::make('password123'); 
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Upload Foto Profil
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            // Simpan foto baru
            $user->foto = $request->file('foto')->store('profile_fotos', 'public');
        }

        // Update data lainnya
        $user->name = $request->name;
        $user->email = $request->email;
        $user->nip = $request->nip;
        $user->jabatan = $request->jabatan;
        $user->unit_kerja = $request->unit_kerja;
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}