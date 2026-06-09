<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun - Admin Panel</title>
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
            <a href="/admin/kontak" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-address-book w-5"></i> Info Kontak
            </a>
        </div>

        <div class="p-4 border-t border-gray-200">
            <a href="/admin/pengaturan" class="flex items-center gap-3 px-4 py-3 bg-sidebar-active text-gray-900 rounded-lg transition font-semibold shadow-sm">
                <i class="fa-solid fa-gear w-5"></i> Pengaturan
            </a>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-full overflow-hidden">
        
        <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-8 flex-shrink-0 z-10">
            <div class="flex items-center gap-8 w-2/3">
                <h2 class="text-xl font-bold text-brand-blue">Pengaturan</h2>
                <div class="relative w-full max-w-md hidden md:block">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                    </div>
                    <input type="text" placeholder="Cari data siswa, guru..." class="w-full pl-11 pr-4 py-2 border border-gray-300 rounded-full text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition shadow-sm">
                </div>
            </div>

            <div class="flex items-center gap-6">
                <button class="text-gray-500 hover:text-brand-blue transition relative">
                    <i class="fa-regular fa-bell text-xl"></i>
                </button>
                <div class="h-8 w-px bg-gray-300"></div>
                <div class="flex items-center gap-3 cursor-pointer">
                    <img src="{{ $user->foto ? asset('storage/'.$user->foto) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=E5E7EB&color=4B5563' }}" alt="Admin" class="w-9 h-9 rounded-full border border-gray-200 object-cover">
                    <div class="hidden sm:block">
                        <p class="text-sm font-bold text-gray-900 leading-tight">{{ $user->name }}</p>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto flex flex-col justify-between">
            
            <div class="p-8 max-w-6xl mx-auto w-full">
                
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                    </div>
                @endif

                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-brand-blue mb-2">Pengaturan Akun</h2>
                    <p class="text-gray-600 text-sm">Kelola informasi profil dan konfigurasi keamanan akun Anda.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <div class="lg:col-span-2">
                        <form action="{{ route('pengaturan.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                            @csrf
                            @method('PUT')
                            
                            <div class="px-8 py-5 border-b border-gray-100 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <i class="fa-regular fa-user text-brand-green text-lg"></i>
                                    <h3 class="text-lg font-bold text-brand-blue">Biodata</h3>
                                </div>
                                <button type="submit" class="bg-brand-blue text-white font-semibold px-5 py-2 rounded-lg hover:bg-[#07182b] transition flex items-center gap-2 shadow-sm text-sm">
                                    <i class="fa-solid fa-floppy-disk"></i> Simpan Profil
                                </button>
                            </div>

                            <div class="p-8">
                                <div class="flex flex-col md:flex-row gap-8 mb-8">
                                    
                                    <div class="flex flex-col items-center gap-4 flex-shrink-0">
                                        <div class="w-32 h-32 rounded-xl bg-gray-100 overflow-hidden border border-gray-200">
                                            <img src="{{ $user->foto ? asset('storage/'.$user->foto) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=E5E7EB&color=4B5563' }}" alt="Profile" class="w-full h-full object-cover">
                                        </div>
                                        <input type="file" name="foto" accept="image/*" class="w-full max-w-[130px] text-[11px] file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-brand-blue file:text-white cursor-pointer">
                                        <span class="bg-[#7EF593] text-green-900 px-4 py-1.5 rounded-full text-xs font-semibold w-full text-center">Active Account</span>
                                    </div>

                                    <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-4">
                                        <div>
                                            <label class="block text-xs text-gray-500 font-semibold tracking-wider uppercase mb-1.5">Nama Lengkap</label>
                                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-900 font-semibold focus:ring-2 focus:ring-brand-blue outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-xs text-gray-500 font-semibold tracking-wider uppercase mb-1.5">NIP / ID Pegawai</label>
                                            <input type="text" name="nip" value="{{ old('nip', $user->nip) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-brand-blue outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-xs text-gray-500 font-semibold tracking-wider uppercase mb-1.5">Jabatan</label>
                                            <input type="text" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-brand-blue outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-xs text-gray-500 font-semibold tracking-wider uppercase mb-1.5">Alamat Email</label>
                                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-brand-blue outline-none">
                                        </div>
                                    </div>
                                </div>

                                <div class="border-t border-gray-100 pt-6 mb-8 text-center md:text-left">
                                    <label class="block text-xs text-gray-500 font-semibold tracking-wider uppercase mb-1.5">Unit Kerja</label>
                                    <input type="text" name="unit_kerja" value="{{ old('unit_kerja', $user->unit_kerja) }}" placeholder="Contoh: Sekretariat Tata Usaha - SD N 2 Parikesit" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-brand-blue outline-none">
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="bg-gray-100 rounded-lg p-4 text-center">
                                        <p class="text-xs text-gray-500 mb-1">Dibuat Pada</p>
                                        <p class="text-sm font-bold text-gray-900">{{ $user->created_at ? $user->created_at->format('d M Y') : 'Hari ini' }}</p>
                                    </div>
                                    <div class="bg-gray-100 rounded-lg p-4 text-center">
                                        <p class="text-xs text-gray-500 mb-1">Keamanan Akun</p>
                                        <p class="text-sm font-bold text-[#007A33] flex items-center justify-center gap-1">
                                            <i class="fa-solid fa-shield-check"></i> Tinggi
                                        </p>
                                    </div>
                                    <div class="bg-gray-100 rounded-lg p-4 text-center">
                                        <p class="text-xs text-gray-500 mb-1">Versi Sistem</p>
                                        <p class="text-sm font-bold text-gray-900">v2.4.0-stable</p>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="lg:col-span-1 space-y-6">
                        
                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                            <h3 class="text-sm font-bold text-brand-blue tracking-wider uppercase mb-4">Keamanan & Akses</h3>
                            <div class="space-y-3">
                                <button class="w-full flex items-center justify-between border border-gray-300 rounded-lg p-4 hover:bg-gray-50 transition">
                                    <div class="flex items-center gap-3 text-gray-700">
                                        <i class="fa-solid fa-lock w-5 text-center"></i>
                                        <span class="font-semibold text-sm">Ganti Kata Sandi</span>
                                    </div>
                                    <i class="fa-solid fa-chevron-right text-gray-400 text-xs"></i>
                                </button>
                                <button class="w-full flex items-center justify-between border border-gray-300 rounded-lg p-4 hover:bg-gray-50 transition">
                                    <div class="flex items-center gap-3 text-gray-700">
                                        <i class="fa-solid fa-shield-halved w-5 text-center"></i>
                                        <span class="font-semibold text-sm">Dua Faktor (2FA)</span>
                                    </div>
                                    <i class="fa-solid fa-chevron-right text-gray-400 text-xs"></i>
                                </button>
                                <button class="w-full flex items-center justify-between border border-gray-300 rounded-lg p-4 hover:bg-gray-50 transition">
                                    <div class="flex items-center gap-3 text-gray-700">
                                        <i class="fa-solid fa-laptop-mobile w-5 text-center"></i>
                                        <span class="font-semibold text-sm">Sesi Perangkat</span>
                                    </div>
                                    <i class="fa-solid fa-chevron-right text-gray-400 text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                            <h3 class="text-sm font-bold text-brand-blue tracking-wider uppercase mb-5">Preferensi Aplikasi</h3>
                            <div class="space-y-5">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3 text-gray-700">
                                        <i class="fa-regular fa-bell w-5 text-center"></i>
                                        <span class="font-semibold text-sm">Notifikasi Email</span>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" value="" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#22c55e]"></div>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3 text-gray-700">
                                        <i class="fa-regular fa-moon w-5 text-center"></i>
                                        <span class="font-semibold text-sm">Mode Gelap</span>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" value="" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#22c55e]"></div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="bg-red-50 rounded-xl border border-red-100 shadow-sm p-6">
                            <h3 class="text-sm font-bold text-[#B91C1C] tracking-wider uppercase mb-4">Danger Zone</h3>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-[#B91C1C] text-white font-semibold py-3.5 rounded-lg hover:bg-red-800 transition flex items-center justify-center gap-2 shadow-sm mb-3 text-sm">
                                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout Sekarang
                                </button>
                            </form>
                            <p class="text-xs text-[#B91C1C] text-center font-medium">Pastikan pekerjaan Anda telah disimpan.</p>
                        </div>

                    </div>

                </div>
            </div>

            <footer class="w-full border-t border-gray-200 py-6 mt-auto">
                <div class="max-w-6xl mx-auto px-8 text-center">
                    <p class="text-sm text-gray-500 font-medium">&copy; 2024 SD N 2 Parikesit. Developed for Academic Data Management.</p>
                </div>
            </footer>

        </main>
    </div>

</body>
</html>