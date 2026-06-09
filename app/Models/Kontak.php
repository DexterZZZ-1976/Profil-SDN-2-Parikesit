<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    protected $fillable = ['judul_kontak', 'deskripsi_kontak', 'email', 'telepon', 'alamat', 'instagram_url', 'facebook_url', 'youtube_url', 'tiktok_url', 'map_url', 'map_image'];
}