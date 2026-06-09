<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $fillable = [
        'foto', 'nama', 'nip', 'email', 'jabatan', 
        'pendidikan', 'mapel', 'whatsapp', 'tugas_akademik'
    ];

    // Mengubah JSON di database menjadi Array di PHP
    protected $casts = [
        'tugas_akademik' => 'array',
    ];
}