<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan baris ini untuk menghapus tabel lama yang nyangkut
        Schema::dropIfExists('header_fasilitas');

        Schema::create('header_fasilitas', function (Blueprint $table) {
            $table->id();
            $table->string('judul_halaman')->default('Fasilitas Sekolah');
            $table->text('deskripsi_halaman')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('header_fasilitas');
    }
};