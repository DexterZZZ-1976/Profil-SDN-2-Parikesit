@php
    // Mengambil jumlah pesan yang belum dibaca untuk notifikasi badge di sidebar
    $unreadCount = \App\Models\Pesan::where('is_read', false)->count();
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Beranda - Admin Panel</title>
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
            
            <a href="/admin/beranda-edit" class="flex items-center gap-3 px-4 py-3 bg-sidebar-active text-gray-900 rounded-lg transition font-semibold shadow-sm">
                <i class="fa-solid fa-window-maximize w-5"></i> Konten Beranda
            </a>
            
            <a href="/admin/profil-edit" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-school w-5"></i> Profil Sekolah
            </a>
            <a href="/admin/guru" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-chalkboard-user w-5"></i> Guru
            </a>
            <a href="/admin/siswa" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-users w-5"></i> Siswa
            </a>
            <a href="/admin/fasilitas-edit" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-building w-5"></i> Fasilitas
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
                @if($unreadCount > 0)
                <span class="bg-[#007A33] text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $unreadCount }}</span>
                @endif
            </a>
            <a href="/admin/kontak" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-address-book w-5"></i> Info Kontak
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
            <h2 class="text-xl font-bold text-brand-blue">Kelola Halaman Utama (Beranda)</h2>
            <div class="flex items-center gap-3 cursor-pointer">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-900 leading-tight">Admin Utama</p>
                </div>
                <img src="https://ui-avatars.com/api/?name=Admin+Utama" alt="Admin" class="w-9 h-9 rounded-full border border-gray-200">
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            
            @if(session('success'))
                <div class="max-w-5xl mx-auto mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg flex items-center gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-check text-xl text-green-600"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif
            
            <form action="{{ route('beranda.update') }}" method="POST" enctype="multipart/form-data" class="max-w-5xl mx-auto pb-10">
                @csrf
                @method('PUT')
                
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                    <div>
                        <h2 class="text-3xl font-bold text-brand-blue mb-2">Manajemen Konten Beranda</h2>
                        <p class="text-gray-600 text-sm">Sesuaikan teks selamat datang, ucapan kepala sekolah, banner, serta angka statistik situs.</p>
                    </div>
                    <button type="submit" class="bg-[#007A33] text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-green-800 transition flex items-center gap-2 shadow-sm text-sm">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8 mb-6">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <i class="fa-regular fa-image text-brand-blue text-xl"></i>
                        <h3 class="text-lg font-bold text-brand-blue">Bagian Atas (Hero Banner)</h3>
                    </div>
                    
                    <div class="space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Judul Utama Beranda</label>
                                <input type="text" name="hero_title" value="{{ old('hero_title', $beranda->hero_title ?? 'Selamat Datang di SD N 2 Parikesit') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Sub-Judul (Slogan)</label>
                                <input type="text" name="hero_subtitle" value="{{ old('hero_subtitle', $beranda->hero_subtitle ?? 'Unggul dalam Prestasi, Santun dalam Budi Pekerti.') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Gambar Background Banner</label>
                            <div class="flex flex-col sm:flex-row gap-4 items-center bg-gray-50 p-4 border border-gray-200 rounded-xl">
                                <img src="{{ $beranda->hero_bg ? asset('storage/' . $beranda->hero_bg) : 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?q=80&w=400&auto=format&fit=crop' }}" class="w-36 h-20 object-cover rounded-lg border border-gray-300 bg-white">
                                <div class="flex-1 w-full">
                                    <input type="file" name="hero_bg" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-white file:text-gray-700 file:border-gray-300 file:border hover:file:bg-gray-50 cursor-pointer">
                                    <p class="text-[11px] text-gray-500 mt-1.5">Rekomendasi ukuran lanskap lebar (Maks. 5MB).</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8 mb-6">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <i class="fa-solid fa-table-cells-large text-brand-blue text-xl"></i>
                        <h3 class="text-lg font-bold text-brand-blue">Tiga Kotak Informasi Sorotan</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="border border-gray-200 rounded-xl p-4 bg-gray-50/50">
                            <div class="flex items-center gap-2 mb-3 font-bold text-sm text-brand-blue">
                                <span class="w-6 h-6 rounded-full bg-blue-100 text-center flex items-center justify-center text-xs">1</span> Kotak Profil
                            </div>
                            <div class="space-y-3">
                                <input type="text" name="box1_title" value="{{ old('box1_title', $beranda->box1_title ?? 'Profil') }}" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs font-semibold outline-none bg-white">
                                <textarea name="box1_desc" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs text-gray-600 outline-none resize-none bg-white">{{ old('box1_desc', $beranda->box1_desc ?? 'Informasi detail mengenai sejarah dan visi misi.') }}</textarea>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-xl p-4 bg-gray-50/50">
                            <div class="flex items-center gap-2 mb-3 font-bold text-sm text-brand-blue">
                                <span class="w-6 h-6 rounded-full bg-green-100 text-center flex items-center justify-center text-xs">2</span> Kotak Data Guru
                            </div>
                            <div class="space-y-3">
                                <input type="text" name="box2_title" value="{{ old('box2_title', $beranda->box2_title ?? 'Data Guru') }}" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs font-semibold outline-none bg-white">
                                <textarea name="box2_desc" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs text-gray-600 outline-none resize-none bg-white">{{ old('box2_desc', $beranda->box2_desc ?? 'Kenali tenaga pendidik profesional kami.') }}</textarea>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-xl p-4 bg-gray-50/50">
                            <div class="flex items-center gap-2 mb-3 font-bold text-sm text-brand-blue">
                                <span class="w-6 h-6 rounded-full bg-gray-200 text-center flex items-center justify-center text-xs">3</span> Kotak Jadwal
                            </div>
                            <div class="space-y-3">
                                <input type="text" name="box3_title" value="{{ old('box3_title', $beranda->box3_title ?? 'Jadwal') }}" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs font-semibold outline-none bg-white">
                                <textarea name="box3_desc" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs text-gray-600 outline-none resize-none bg-white">{{ old('box3_desc', $beranda->box3_desc ?? 'Jadwal kegiatan akademik dan ekstrakurikuler.') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8 mb-6">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <i class="fa-solid fa-quote-left text-brand-blue text-xl"></i>
                        <h3 class="text-lg font-bold text-brand-blue">Sambutan Kepala Sekolah</h3>
                    </div>
                    
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="w-full md:w-1/4 flex flex-col items-center">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2 w-full text-center">Foto Utama</label>
                            <div class="w-36 h-48 border border-gray-300 rounded-xl overflow-hidden bg-gray-100 mb-3 shadow-inner">
                                <img src="{{ $beranda->kepsek_img ? asset('storage/' . $beranda->kepsek_img) : 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=250&auto=format&fit=crop' }}" class="w-full h-full object-cover object-top bg-white">
                            </div>
                            <label class="text-xs bg-blue-50 text-brand-blue px-3 py-1.5 rounded border border-brand-blue font-semibold cursor-pointer hover:bg-blue-100 transition">
                                Ganti Foto
                                <input type="file" name="kepsek_img" accept="image/*" class="hidden">
                            </label>
                        </div>
                        
                        <div class="w-full md:w-3/4 space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Judul Sambutan</label>
                                <input type="text" name="welcome_title" value="{{ old('welcome_title', $beranda->welcome_title ?? 'Membangun Generasi Cerdas & Berkarakter') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Isi Teks Sambutan</label>
                                <textarea name="welcome_text" rows="5" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none resize-none leading-relaxed">{{ old('welcome_text', $beranda->welcome_text ?? 'Selamat datang di website resmi SD N 2 Parikesit...') }}</textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-900 mb-2">Nama Kepala Sekolah</label>
                                    <input type="text" name="welcome_name" value="{{ old('welcome_name', $beranda->welcome_name ?? 'Sukirno, S.Pd. SD') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm text-gray-700 outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-900 mb-2">Sub-Jabatan / Label</label>
                                    <input type="text" name="welcome_role" value="{{ old('welcome_role', $beranda->welcome_role ?? 'Kepala Sekolah SD N 2 Parikesit') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm text-gray-700 outline-none">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <i class="fa-solid fa-chart-bar text-brand-blue text-xl"></i>
                        <h3 class="text-lg font-bold text-brand-blue">Counter Statistik Sekolah</h3>
                    </div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div class="bg-gray-50 p-4 border border-gray-200 rounded-xl">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Jumlah Siswa</label>
                            <input type="number" name="stat_siswa" value="{{ old('stat_siswa', $beranda->stat_siswa ?? 86) }}" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-center font-bold text-gray-800 text-lg outline-none bg-white">
                        </div>
                        <div class="bg-gray-50 p-4 border border-gray-200 rounded-xl">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Jumlah Guru</label>
                            <input type="number" name="stat_guru" value="{{ old('stat_guru', $beranda->stat_guru ?? 12) }}" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-center font-bold text-gray-800 text-lg outline-none bg-white">
                        </div>
                        <div class="bg-gray-50 p-4 border border-gray-200 rounded-xl">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Jumlah Prestasi</label>
                            <input type="number" name="stat_prestasi" value="{{ old('stat_prestasi', $beranda->stat_prestasi ?? 24) }}" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-center font-bold text-gray-800 text-lg outline-none bg-white">
                        </div>
                        <div class="bg-gray-50 p-4 border border-gray-200 rounded-xl">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Jumlah Fasilitas</label>
                            <input type="number" name="stat_fasilitas" value="{{ old('stat_fasilitas', $beranda->stat_fasilitas ?? 15) }}" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-center font-bold text-gray-800 text-lg outline-none bg-white">
                        </div>
                    </div>
                </div>

            </form>
        </main>
    </div>

</body>
</html>