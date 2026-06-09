<?php
namespace App\Http\Controllers;

use App\Models\Pesan;
use Illuminate\Http\Request;

class PesanController extends Controller
{
    // Simpan pesan dari pengunjung (Halaman Publik)
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'email' => 'required|email',
            'subjek' => 'required|string',
            'pesan' => 'required|string',
        ]);

        Pesan::create($request->all());
        return back()->with('success', 'Pesan Anda berhasil dikirim! Kami akan segera merespons.');
    }

    // Tampilkan kotak masuk Admin
    public function adminIndex(Request $request)
    {
        $pesans = Pesan::latest()->get();
        $unreadCount = Pesan::where('is_read', false)->count();
        
        $activePesan = null;
        if ($request->has('id')) {
            $activePesan = Pesan::find($request->id);
            // Tandai sudah dibaca jika diklik
            if ($activePesan && !$activePesan->is_read) {
                $activePesan->update(['is_read' => true]);
                $unreadCount--; // Kurangi hitungan badge
            }
        } elseif ($pesans->count() > 0) {
            // Tampilkan pesan pertama secara default
            $activePesan = $pesans->first();
        }

        return view('admin.pesan', compact('pesans', 'activePesan', 'unreadCount'));
    }

    // Hapus Pesan
    public function destroy($id)
    {
        Pesan::findOrFail($id)->delete();
        return redirect('/admin/pesan')->with('success', 'Pesan berhasil dihapus.');
    }
}