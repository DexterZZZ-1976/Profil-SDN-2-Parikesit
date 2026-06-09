<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = [
    'nama', 'nisn', 'jk', 'tempat_lahir', 'tgl_lahir', 'agama', 
    'alamat', 'kelas', 'tahun_masuk', 'status', 'nama_ayah', 'nama_ibu', 'kontak_ortu'
    ];
}
