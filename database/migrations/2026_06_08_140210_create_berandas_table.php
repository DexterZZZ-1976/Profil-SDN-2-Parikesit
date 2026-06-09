<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berandas', function (Blueprint $table) {
            $table->id();

            // Hero Section
            $table->string('hero_title')->nullable();
            $table->string('hero_subtitle')->nullable();
            $table->string('hero_bg')->nullable(); // Untuk gambar background

            // 3 Kotak Informasi
            $table->string('box1_title')->nullable();
            $table->text('box1_desc')->nullable();
            $table->string('box2_title')->nullable();
            $table->text('box2_desc')->nullable();
            $table->string('box3_title')->nullable();
            $table->text('box3_desc')->nullable();

            // Sambutan Kepala Sekolah
            $table->string('welcome_title')->nullable();
            $table->text('welcome_text')->nullable();
            $table->string('welcome_name')->nullable();
            $table->string('welcome_role')->nullable();
            $table->string('kepsek_img')->nullable(); // Untuk foto kepsek

            // Statistik
            $table->integer('stat_siswa')->default(0);
            $table->integer('stat_guru')->default(0);
            $table->integer('stat_prestasi')->default(0);
            $table->integer('stat_fasilitas')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berandas');
    }
};