<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kontak - Admin Panel</title>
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
            <a href="/admin/profil" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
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
            
            @php $unread = \App\Models\Pesan::where('is_read', false)->count(); @endphp
            <a href="/admin/pesan" class="flex items-center justify-between px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <div class="flex items-center gap-3">
                    <i class="fa-regular fa-envelope w-5"></i> Pesan Masuk
                </div>
                @if($unread > 0)
                <span class="bg-[#007A33] text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $unread }}</span>
                @endif
            </a>
            <a href="/admin/kontak" class="flex items-center gap-3 px-4 py-3 bg-sidebar-active text-gray-900 rounded-lg transition font-semibold shadow-sm">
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
            <h2 class="text-xl font-bold text-brand-blue">Kelola Info Kontak</h2>
            <div class="flex items-center gap-3 cursor-pointer">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-900 leading-tight">Admin Utama</p>
                </div>
                <img src="https://ui-avatars.com/api/?name=Admin+Utama" alt="Admin" class="w-9 h-9 rounded-full border border-gray-200">
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            
            <form action="{{ route('kontak.update') }}" method="POST" enctype="multipart/form-data" class="max-w-5xl mx-auto pb-10">
                @csrf
                @method('PUT')
                
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6">
                        <strong>Berhasil!</strong> {{ session('success') }}
                    </div>
                @endif

                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                    <div>
                        <h2 class="text-3xl font-bold text-brand-blue mb-2">Manajemen Informasi Kontak</h2>
                        <p class="text-gray-600 text-sm">Sesuaikan alamat, email, nomor telepon, hingga tautan media sosial sekolah.</p>
                    </div>
                    <button type="submit" class="bg-[#007A33] text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-green-800 transition flex items-center gap-2 shadow-sm text-sm">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8 mb-6">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <i class="fa-solid fa-heading text-brand-blue text-xl"></i>
                        <h3 class="text-lg font-bold text-brand-blue">Teks Pembuka Halaman</h3>
                    </div>
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Judul Utama</label>
                            <input type="text" name="judul_kontak" value="{{ old('judul_kontak', $kontak->judul_kontak ?? 'Hubungi Kami') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Deskripsi Singkat</label>
                            <textarea name="deskripsi_kontak" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none resize-none leading-relaxed">{{ old('deskripsi_kontak', $kontak->deskripsi_kontak ?? 'Kami selalu terbuka untuk mendengar masukan, pertanyaan, atau saran dari Anda. Silakan hubungi kami melalui formulir di bawah ini atau kunjungi sekolah kami.') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8 mb-6">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <i class="fa-solid fa-address-card text-brand-blue text-xl"></i>
                        <h3 class="text-lg font-bold text-brand-blue">Informasi Kontak Resmi</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Email Resmi Sekolah</label>
                            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-brand-blue">
                                <div class="px-4 py-2.5 bg-gray-50 text-gray-500 border-r border-gray-300"><i class="fa-solid fa-envelope"></i></div>
                                <input type="email" name="email" value="{{ old('email', $kontak->email ?? 'info@sdn2parikesit.sch.id') }}" class="w-full px-4 py-2.5 text-sm text-gray-700 outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Nomor Telepon</label>
                            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-brand-blue">
                                <div class="px-4 py-2.5 bg-gray-50 text-gray-500 border-r border-gray-300"><i class="fa-solid fa-phone"></i></div>
                                <input type="text" name="telepon" value="{{ old('telepon', $kontak->telepon ?? '(0274) 123-4567') }}" class="w-full px-4 py-2.5 text-sm text-gray-700 outline-none">
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Alamat Lengkap</label>
                            <div class="flex border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-brand-blue">
                                <div class="px-4 py-3 bg-gray-50 text-gray-500 border-r border-gray-300"><i class="fa-solid fa-location-dot mt-1"></i></div>
                                <textarea name="alamat" rows="2" class="w-full px-4 py-3 text-sm text-gray-700 outline-none resize-none">{{ old('alamat', $kontak->alamat ?? "Jl. Pendidikan No. 123,\nParikesit, Jawa Tengah") }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8 mb-6">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <i class="fa-solid fa-hashtag text-brand-blue text-xl"></i>
                        <h3 class="text-lg font-bold text-brand-blue">Tautan Media Sosial</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Instagram URL</label>
                            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-brand-blue">
                                <div class="px-4 py-2.5 bg-gray-50 text-pink-600 border-r border-gray-300"><i class="fa-brands fa-instagram"></i></div>
                                <input type="url" name="instagram_url" value="{{ old('instagram_url', $kontak->instagram_url) }}" placeholder="https://instagram.com/..." class="w-full px-4 py-2.5 text-sm text-gray-700 outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Facebook URL</label>
                            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-brand-blue">
                                <div class="px-4 py-2.5 bg-gray-50 text-blue-600 border-r border-gray-300"><i class="fa-brands fa-facebook-f"></i></div>
                                <input type="url" name="facebook_url" value="{{ old('facebook_url', $kontak->facebook_url) }}" placeholder="https://facebook.com/..." class="w-full px-4 py-2.5 text-sm text-gray-700 outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">YouTube URL</label>
                            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-brand-blue">
                                <div class="px-4 py-2.5 bg-gray-50 text-red-600 border-r border-gray-300"><i class="fa-brands fa-youtube"></i></div>
                                <input type="url" name="youtube_url" value="{{ old('youtube_url', $kontak->youtube_url) }}" placeholder="https://youtube.com/..." class="w-full px-4 py-2.5 text-sm text-gray-700 outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">TikTok URL</label>
                            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-brand-blue">
                                <div class="px-4 py-2.5 bg-gray-50 text-gray-900 border-r border-gray-300"><i class="fa-brands fa-tiktok"></i></div>
                                <input type="url" name="tiktok_url" value="{{ old('tiktok_url', $kontak->tiktok_url) }}" placeholder="https://tiktok.com/..." class="w-full px-4 py-2.5 text-sm text-gray-700 outline-none">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <i class="fa-solid fa-map-location-dot text-brand-blue text-xl"></i>
                        <h3 class="text-lg font-bold text-brand-blue">Peta Lokasi</h3>
                    </div>
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Tautan Google Maps</label>
                            <input type="url" name="map_url" value="{{ old('map_url', $kontak->map_url) }}" placeholder="https://maps.google.com/..." class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none">
                            <p class="text-xs text-gray-500 mt-2">Tautan ini digunakan ketika pengunjung mengklik tombol "Lihat di Google Maps".</p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Gambar Cover Peta</label>
                            <div class="flex flex-col sm:flex-row gap-4 items-center bg-gray-50 p-4 border border-gray-200 rounded-xl">
                                <img src="{{ $kontak->map_image ? asset('storage/' . $kontak->map_image) : 'https://images.unsplash.com/photo-1524661135-423995f22d0b?q=80&w=400&auto=format&fit=crop' }}" class="w-36 h-20 object-cover rounded-lg border border-gray-300">
                                <div class="flex-1 w-full">
                                    <input type="file" name="map_image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-white file:text-gray-700 file:border-gray-300 file:border hover:file:bg-gray-50 cursor-pointer">
                                    <p class="text-[11px] text-gray-500 mt-1.5">Gambar untuk latar belakang area peta di halaman publik (Maks 2MB).</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </main>
    </div>

</body>
</html>