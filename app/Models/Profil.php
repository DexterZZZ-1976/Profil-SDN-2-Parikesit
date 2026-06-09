<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    protected $fillable = [
        'nama_sekolah', 'npsn', 'akreditasi', 'tahun_berdiri', 'alamat',
        'nama_kepsek', 'nip_kepsek', 'quote_kepsek', 'foto_kepsek',
        'sejarah', 'visi', 'misi', 'gambar_struktur'
    ];
}