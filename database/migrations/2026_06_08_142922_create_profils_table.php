<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profils', function (Blueprint $table) {
            $table->id();
            
            // Identitas Sekolah
            $table->string('nama_sekolah')->nullable();
            $table->string('npsn')->nullable();
            $table->string('akreditasi')->nullable();
            $table->string('tahun_berdiri')->nullable();
            $table->text('alamat')->nullable();

            // Profil Kepala Sekolah
            $table->string('nama_kepsek')->nullable();
            $table->string('nip_kepsek')->nullable();
            $table->text('quote_kepsek')->nullable();
            $table->string('foto_kepsek')->nullable();

            // Sejarah, Visi, Misi, Struktur
            $table->text('sejarah')->nullable();
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->string('gambar_struktur')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profils');
    }
};