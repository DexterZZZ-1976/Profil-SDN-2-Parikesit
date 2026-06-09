<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeaderFasilitas extends Model
{
    protected $table = 'header_fasilitas';
    
    protected $fillable = [
        'judul_halaman', 
        'deskripsi_halaman'
    ];
}