<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Beranda extends Model
{
    protected $fillable = [
        'hero_title', 'hero_subtitle', 'hero_bg',
        'box1_title', 'box1_desc', 'box2_title', 'box2_desc', 'box3_title', 'box3_desc',
        'welcome_title', 'welcome_text', 'welcome_name', 'welcome_role', 'kepsek_img',
        'stat_siswa', 'stat_guru', 'stat_prestasi', 'stat_fasilitas'
    ];
}