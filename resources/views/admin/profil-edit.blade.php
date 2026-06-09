<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Sekolah - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-blue': '#0A2540',
                        'brand-green': '#007A33',
                        'bg-admin': '#F8FAFC',
                        'sidebar-active': '#7EF593'
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-bg-admin text-gray-800 font-sans antialiased h-screen overflow-hidden flex">

    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col h-full flex-shrink-0 z-20">
        <div class="h-20 flex items-center px-6 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-brand-blue text-white rounded-lg flex items-center justify-center text-lg">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <h1 class="font-bold text-brand-blue text-lg leading-tight">Admin Panel</h1>
                    <p class="text-xs text-gray-500">SD N 2 Parikesit</p>
                </div>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
            
            <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-border-all w-5"></i> Dashboard
            </a>

            <a href="/admin/beranda" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-window-maximize w-5"></i> Konten Beranda
            </a>

            <a href="/admin/profil" class="flex items-center gap-3 px-4 py-3 bg-sidebar-active text-gray-900 rounded-lg transition font-semibold shadow-sm">
                <i class="fa-solid fa-school w-5"></i> Profil Sekolah
            </a>

            <a href="/admin/guru" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-chalkboard-user w-5"></i> Guru
            </a>

            <a href="/admin/siswa" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-users w-5"></i> Siswa
            </a>
            
            <a href="/admin/fasilitas" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-building w-5"></i> Fasilitas
            </a>
            
            <a href="/admin/galeri" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-regular fa-image w-5"></i> Galeri Utama
            </a>
            
            <a href="/admin/prestasi" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-trophy w-5"></i> Data Prestasi
            </a>
            
            <a href="/admin/kegiatan" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-camera-retro w-5"></i> Data Kegiatan
            </a>

            <a href="/admin/pesan" class="flex items-center justify-between px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <div class="flex items-center gap-3">
                    <i class="fa-regular fa-envelope w-5"></i> Pesan Masuk
                </div>
                <span class="bg-[#007A33] text-white text-[10px] font-bold px-2 py-0.5 rounded-full">3</span>
            </a>

        </div>

        <div class="p-4 border-t border-gray-200">
            <a href="/admin/pengaturan" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-gear w-5"></i> Pengaturan
            </a>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-full overflow-hidden">
        
        <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-8 flex-shrink-0 z-10">
            <h2 class="text-xl font-bold text-brand-blue">Edit Profil Sekolah</h2>
            <div class="flex items-center gap-6">
                <button class="text-gray-500 hover:text-brand-blue transition relative">
                    <i class="fa-regular fa-bell text-xl"></i>
                </button>
                <div class="h-8 w-px bg-gray-300"></div>
                <div class="flex items-center gap-3 cursor-pointer">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-gray-900 leading-tight">Admin Utama</p>
                    </div>
                    <img src="https://ui-avatars.com/api/?name=Admin+Utama" alt="Admin" class="w-9 h-9 rounded-full border border-gray-200">
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            
            @if(session('success'))
                <div class="max-w-5xl mx-auto mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg flex items-center gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="max-w-5xl mx-auto pb-10">
                @csrf
                @method('PUT')
                
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                    <div>
                        <h2 class="text-3xl font-bold text-brand-blue mb-2">Manajemen Profil Sekolah</h2>
                        <p class="text-gray-600 text-sm">Kelola informasi identitas, kepala sekolah, sejarah, visi misi, dan struktur organisasi.</p>
                    </div>
                    <button type="submit" class="bg-[#007A33] text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-green-800 transition flex items-center gap-2 shadow-sm text-sm">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8 mb-6">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <i class="fa-regular fa-id-card text-brand-blue text-xl"></i>
                        <h3 class="text-lg font-bold text-brand-blue">Identitas Sekolah</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Nama Sekolah</label>
                            <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah', $profil->nama_sekolah ?? 'SD Negeri 2 Parikesit') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">NPSN</label>
                            <input type="text" name="npsn" value="{{ old('npsn', $profil->npsn ?? '20306680') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Status Akreditasi</label>
                            <select name="akreditasi" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none">
                                <option value="A (Unggul)" {{ old('akreditasi', $profil->akreditasi ?? '') == 'A (Unggul)' ? 'selected' : '' }}>A (Unggul)</option>
                                <option value="B (Baik)" {{ old('akreditasi', $profil->akreditasi ?? '') == 'B (Baik)' ? 'selected' : '' }}>B (Baik)</option>
                                <option value="C (Cukup)" {{ old('akreditasi', $profil->akreditasi ?? '') == 'C (Cukup)' ? 'selected' : '' }}>C (Cukup)</option>
                                <option value="Belum Terakreditasi" {{ old('akreditasi', $profil->akreditasi ?? '') == 'Belum Terakreditasi' ? 'selected' : '' }}>Belum Terakreditasi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Tahun Berdiri</label>
                            <input type="number" name="tahun_berdiri" value="{{ old('tahun_berdiri', $profil->tahun_berdiri ?? '1982') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Alamat Lengkap</label>
                            <textarea name="alamat" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none resize-none">{{ old('alamat', $profil->alamat ?? 'Jl. Dieng Km 23, Parikesit, Kec. Kejajar') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8 mb-6">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <i class="fa-solid fa-user-tie text-brand-blue text-xl"></i>
                        <h3 class="text-lg font-bold text-brand-blue">Profil Kepala Sekolah</h3>
                    </div>
                    <div class="flex flex-col md:flex-row gap-8">
                        <div class="w-full md:w-1/3 flex flex-col items-center">
                            <div class="w-40 h-40 rounded-full border border-gray-200 overflow-hidden mb-4 bg-gray-100 shadow-inner">
                                <img src="{{ $profil->foto_kepsek ? asset('storage/' . $profil->foto_kepsek) : 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=250&auto=format&fit=crop' }}" alt="Foto Kepsek" class="w-full h-full object-cover object-top bg-white">
                            </div>
                            <label class="bg-blue-50 text-brand-blue border border-brand-blue px-4 py-2 rounded-lg text-sm font-semibold cursor-pointer hover:bg-blue-100 transition">
                                Ganti Foto
                                <input type="file" name="foto_kepsek" accept="image/png, image/jpeg" class="hidden">
                            </label>
                            <p class="text-[11px] text-gray-500 mt-2 text-center">Format: JPG/PNG (Maks 2MB)</p>
                        </div>
                        <div class="w-full md:w-2/3 space-y-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Nama Lengkap & Gelar</label>
                                <input type="text" name="nama_kepsek" value="{{ old('nama_kepsek', $profil->nama_kepsek ?? 'Sukirno, S.Pd. SD') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">NIP Pegawai</label>
                                <input type="text" name="nip_kepsek" value="{{ old('nip_kepsek', $profil->nip_kepsek ?? '196904012006041012') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Kutipan / Pesan (Quote)</label>
                                <textarea name="quote_kepsek" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none resize-none">{{ old('quote_kepsek', $profil->quote_kepsek ?? 'Pendidikan adalah kunci untuk membuka pintu masa depan yang cerah. Kami berkomitmen memberikan yang terbaik untuk siswa-siswi kami.') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8 mb-6">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <i class="fa-solid fa-clock-rotate-left text-brand-blue text-xl"></i>
                        <h3 class="text-lg font-bold text-brand-blue">Sejarah Singkat</h3>
                    </div>
                    <div>
                        <textarea name="sejarah" rows="6" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none leading-relaxed">{{ old('sejarah', $profil->sejarah ?? "SD Negeri 2 Parikesit didirikan pada tahun 1982 sebagai respons atas meningkatnya kebutuhan akses pendidikan dasar bagi masyarakat di wilayah dataran tinggi Dieng, khususnya di Desa Parikesit. Pada awal berdirinya, sekolah ini hanya memiliki tiga ruang kelas permanen yang dibangun secara gotong royong oleh warga setempat bersama pemerintah daerah.\n\nSeiring berjalannya waktu dan meningkatnya kesadaran masyarakat akan pentingnya pendidikan, SD Negeri 2 Parikesit terus berkembang. Pada tahun 1995, sekolah ini mendapatkan bantuan rehabilitasi total dan penambahan ruang kelas baru, perpustakaan, serta ruang guru yang lebih memadai.\n\nMemasuki era milenium, SD Negeri 2 Parikesit mulai menorehkan berbagai prestasi, baik di tingkat kecamatan maupun kabupaten, khususnya dalam bidang olahraga dan seni budaya lokal. Hingga saat ini, sekolah terus bertransformasi mengadopsi kurikulum modern sambil tetap mempertahankan nilai-nilai kearifan lokal, menjadikannya salah satu sekolah dasar rujukan di Kecamatan Kejajar.") }}</textarea>
                        <p class="text-xs text-gray-500 mt-2"><i class="fa-solid fa-circle-info mr-1"></i> Gunakan "Enter" (Baris baru) untuk memisahkan paragraf. Sistem akan otomatis membaginya menjadi 2 kolom di halaman publik.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <div class="bg-[#0A2540] rounded-xl shadow-sm p-6 md:p-8 text-white">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-white/20">
                            <i class="fa-regular fa-eye text-xl"></i>
                            <h3 class="text-lg font-bold">Visi Sekolah</h3>
                        </div>
                        <textarea name="visi" rows="5" class="w-full border border-white/30 bg-white/10 rounded-lg px-4 py-3 text-sm text-white placeholder-white/50 focus:ring-2 focus:ring-white outline-none resize-none leading-relaxed">{{ old('visi', $profil->visi ?? 'Terwujudnya Peserta Didik yang Bertaqwa, Berprestasi Tinggi, Berbudaya Lingkungan, dan Berwawasan Global.') }}</textarea>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                            <i class="fa-solid fa-flag text-brand-green text-xl"></i>
                            <h3 class="text-lg font-bold text-gray-900">Misi Sekolah</h3>
                        </div>
                        <textarea name="misi" rows="6" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none resize-none leading-relaxed">{{ old('misi', $profil->misi ?? "Menanamkan keimanan dan ketaqwaan melalui pengamalan ajaran agama.\nMengoptimalkan proses pembelajaran dan bimbingan yang aktif, inovatif, kreatif, efektif, dan menyenangkan.\nMembina kemandirian peserta didik melalui kegiatan pembiasaan, kewirausahaan, dan pengembangan diri.\nMenumbuhkembangkan kecintaan terhadap lingkungan sekolah yang bersih, sehat, dan asri.") }}</textarea>
                        <p class="text-xs text-gray-500 mt-2"><i class="fa-solid fa-circle-info mr-1"></i> Tekan <b>Enter</b> untuk membuat poin (bullet) baru pada daftar misi.</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8 mb-6">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <i class="fa-solid fa-sitemap text-brand-blue text-xl"></i>
                        <h3 class="text-lg font-bold text-brand-blue">Bagan Struktur Organisasi</h3>
                    </div>
                    
                    <div class="flex flex-col items-center justify-center p-8 border-2 border-dashed border-gray-300 rounded-xl bg-gray-50/50 hover:bg-gray-50 transition">
                        @if($profil->gambar_struktur)
                            <img src="{{ asset('storage/' . $profil->gambar_struktur) }}" alt="Struktur Organisasi" class="max-h-48 object-contain mb-4 rounded shadow-sm bg-white">
                            <p class="font-bold text-gray-800 text-sm mb-1">Ganti Gambar Flowchart Organisasi</p>
                        @else
                            <i class="fa-regular fa-image text-4xl text-gray-400 mb-3"></i>
                            <p class="font-bold text-gray-800 text-sm mb-1">Unggah Gambar Flowchart Organisasi</p>
                        @endif

                        <p class="text-xs text-gray-500 mb-4 text-center">Gunakan gambar struktur organisasi yang sudah Anda buat (seperti di halaman publik) untuk ditampilkan di sini. (Maks 5MB).</p>
                        <label class="bg-white border border-gray-300 text-gray-700 font-semibold px-4 py-2 rounded-lg text-sm cursor-pointer shadow-sm hover:text-brand-blue hover:border-brand-blue transition">
                            Pilih File Gambar
                            <input type="file" name="gambar_struktur" accept="image/png, image/jpeg" class="hidden">
                        </label>
                    </div>
                </div>

            </form>
        </main>
    </div>

</body>
</html>