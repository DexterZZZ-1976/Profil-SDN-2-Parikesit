<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';
    
    protected $fillable = [
        'nama_fasilitas', 
        'ikon_fasilitas', 
        'deskripsi_fasilitas', 
        'foto_fasilitas'
    ];
}