<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk - Admin Panel</title>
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
            <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-semibold shadow-sm">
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
            <a href="/admin/pesan" class="flex items-center justify-between px-4 py-3 bg-sidebar-active text-gray-900 rounded-lg transition font-medium">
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
            <div class="flex items-center gap-8 w-2/3">
                <h2 class="text-xl font-bold text-gray-900">Pesan Masuk</h2>
            </div>
            <div class="flex items-center gap-6">
                <button class="text-gray-500 hover:text-brand-blue transition relative">
                    <i class="fa-regular fa-bell text-xl"></i>
                    @if($unreadCount > 0)
                    <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
                    @endif
                </button>
                <div class="h-8 w-px bg-gray-300"></div>
                <div class="flex items-center gap-3 cursor-pointer">
                    <img src="https://ui-avatars.com/api/?name=Admin+Utama&background=E5E7EB&color=4B5563" class="w-9 h-9 rounded-full border border-gray-200">
                    <p class="text-sm font-bold text-gray-900 hidden sm:block">Admin Utama</p>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8 bg-bg-admin">
            
            <div class="max-w-6xl mx-auto pb-10">
                
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-brand-blue mb-1">Kotak Masuk</h2>
                        <p class="text-gray-600 text-sm">Kelola pesan, pertanyaan, dan saran dari pengunjung website.</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col md:flex-row h-[600px]">
                    
                    <div class="w-full md:w-2/5 border-r border-gray-200 flex flex-col h-full bg-white">
                        
                        <div class="p-4 border-b border-gray-100 flex-shrink-0">
                            <div class="relative mb-3">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-magnifying-glass text-gray-400 text-sm"></i>
                                </div>
                                <input type="text" placeholder="Cari nama atau email..." class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-1 focus:ring-brand-blue">
                            </div>
                            <div class="flex gap-2">
                                <span class="bg-[#e0f2fe] text-[#0369a1] px-3 py-1 rounded-full text-xs font-bold cursor-pointer hover:bg-blue-200 transition">Semua</span>
                                <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-bold cursor-pointer hover:bg-gray-200 transition">Belum Dibaca ({{ $unreadCount }})</span>
                            </div>
                        </div>

                        <div class="flex-1 overflow-y-auto">
                            
                            @forelse($pesans as $p)
                            <a href="/admin/pesan?id={{ $p->id }}" class="block p-4 border-b border-gray-100 {{ $p->id == optional($activePesan)->id ? 'bg-blue-50' : ($p->is_read ? 'hover:bg-gray-50 border-l-4 border-l-transparent transition opacity-70' : 'bg-[#f8fafc] hover:bg-gray-50 cursor-pointer border-l-4 border-l-[#007A33] transition') }}">
                                <div class="flex justify-between items-start mb-1">
                                    <h4 class="text-sm font-bold text-gray-900">{{ $p->nama }}</h4>
                                    <span class="text-xs font-semibold {{ !$p->is_read ? 'text-[#007A33]' : 'text-gray-400' }}">{{ $p->created_at->diffForHumans() }}</span>
                                </div>
                                <h5 class="text-xs font-bold text-gray-800 mb-1 truncate">{{ $p->subjek }}</h5>
                                <p class="text-xs text-gray-500 truncate">{{ Str::limit($p->pesan, 60) }}</p>
                            </a>
                            @empty
                            <div class="p-6 text-center text-gray-500 text-sm">Belum ada pesan yang masuk.</div>
                            @endforelse

                        </div>
                    </div>

                    <div class="hidden md:flex w-full md:w-3/5 flex-col bg-white">
                        
                        @if($activePesan)
                            <div class="p-6 border-b border-gray-100 flex justify-between items-start bg-gray-50/50">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-brand-blue text-white rounded-full flex items-center justify-center font-bold text-lg shadow-sm">
                                        {{ strtoupper(substr($activePesan->nama, 0, 2)) }}
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-gray-900 leading-tight">{{ $activePesan->nama }}</h3>
                                        <p class="text-xs text-gray-500"><i class="fa-regular fa-envelope mr-1"></i> {{ $activePesan->email }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs font-semibold text-gray-500">{{ $activePesan->created_at->format('d M Y') }}</p>
                                    <p class="text-xs text-gray-400">{{ $activePesan->created_at->format('h:i A') }}</p>
                                </div>
                            </div>

                            <div class="p-8 flex-1 overflow-y-auto">
                                <h2 class="text-xl font-bold text-brand-blue mb-6">{{ $activePesan->subjek }}</h2>
                                
                                <div class="text-sm text-gray-700 leading-relaxed space-y-4 whitespace-pre-wrap">{{ $activePesan->pesan }}</div>
                            </div>

                            <div class="p-4 border-t border-gray-100 bg-gray-50 flex items-center justify-between">
                                <form action="/admin/pesan/{{ $activePesan->id }}" method="POST">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus pesan ini?')" class="text-red-500 hover:bg-red-50 px-4 py-2 rounded-lg font-semibold text-sm transition flex items-center gap-2">
                                        <i class="fa-regular fa-trash-can"></i> Hapus Pesan
                                    </button>
                                </form>
                                <a href="mailto:{{ $activePesan->email }}?subject=Re: {{ $activePesan->subjek }}" class="bg-[#007A33] text-white font-bold px-6 py-2.5 rounded-lg hover:bg-green-800 transition flex items-center gap-2 shadow-sm text-sm">
                                    <i class="fa-solid fa-reply"></i> Balas via Email
                                </a>
                            </div>
                        @else
                            <div class="flex-1 flex flex-col items-center justify-center text-gray-400">
                                <i class="fa-regular fa-envelope-open text-5xl mb-4"></i>
                                <p class="text-sm">Pilih pesan di sebelah kiri untuk membaca detailnya.</p>
                            </div>
                        @endif

                    </div>

                </div>
            </div>

        </main>
    </div>

</body>
</html>