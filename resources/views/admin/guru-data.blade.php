<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Data Guru - Admin Panel</title>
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

            <a href="/admin/guru" class="flex items-center gap-3 px-4 py-3 bg-sidebar-active text-gray-900 rounded-lg transition font-semibold shadow-sm">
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
            <div class="flex items-center gap-8 w-1/2">
                <h2 class="text-xl font-bold text-brand-blue">Guru</h2>
                <div class="relative w-full max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                    </div>
                    <input type="text" placeholder="Cari data siswa, guru..." class="w-full pl-11 pr-4 py-2 border border-gray-300 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition">
                </div>
            </div>

            <div class="flex items-center gap-6">
                <button class="text-gray-500 hover:text-brand-blue transition relative">
                    <i class="fa-regular fa-bell text-xl"></i>
                    <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
                </button>
                <button class="text-gray-500 hover:text-brand-blue transition">
                    <i class="fa-regular fa-circle-question text-xl"></i>
                </button>
                <div class="h-8 w-px bg-gray-300"></div>
                <div class="flex items-center gap-3 cursor-pointer">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-gray-900 leading-tight">Admin Utama</p>
                    </div>
                    <img src="https://ui-avatars.com/api/?name=Admin+Utama&background=E5E7EB&color=4B5563" alt="Admin" class="w-9 h-9 rounded-full border border-gray-200">
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg flex items-center gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-brand-blue mb-1">Manajemen Data Guru</h2>
                    <p class="text-gray-600 text-sm">Kelola informasi tenaga pendidik, jabatan, dan mata pelajaran.</p>
                </div>
                <a href="{{ route('guru.create') }}" class="bg-brand-blue text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-[#07182b] transition flex items-center gap-2 shadow-sm text-sm">
                    <i class="fa-solid fa-plus"></i> Tambah Guru
                </a>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col">
                
                <div class="p-5 border-b border-gray-200 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="relative w-full md:w-96">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                        </div>
                        <input type="text" placeholder="Cari nama atau NIP..." class="w-full pl-11 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition bg-gray-50/50">
                    </div>
                    
                    <div class="flex items-center gap-3 w-full md:w-auto">
                        <button class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition flex items-center gap-2 text-sm whitespace-nowrap font-medium">
                            <i class="fa-solid fa-filter-list text-gray-500"></i> Filter
                        </button>
                        <button class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition flex items-center gap-2 text-sm whitespace-nowrap font-medium">
                            <i class="fa-solid fa-download text-gray-500"></i> Export
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap">
                        <thead>
                            <tr class="bg-gray-50/50 border-b border-gray-200">
                                <th class="py-4 px-6 text-sm font-bold text-gray-900 w-20">Foto</th>
                                <th class="py-4 px-6 text-sm font-bold text-gray-900">Nama Lengkap</th>
                                <th class="py-4 px-6 text-sm font-bold text-gray-900 w-48">NIP</th>
                                <th class="py-4 px-6 text-sm font-bold text-gray-900 w-40">Jabatan</th>
                                <th class="py-4 px-6 text-sm font-bold text-gray-900 w-48">Mata Pelajaran</th>
                                <th class="py-4 px-6 text-sm font-bold text-gray-900 w-24 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            
                            @forelse($gurus as $guru)
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                <td class="py-4 px-6">
                                    @if($guru->foto)
                                        <img src="{{ asset('storage/' . $guru->foto) }}" alt="Foto Guru" class="w-10 h-10 rounded-full object-cover border border-gray-200">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 border border-gray-300">
                                            <i class="fa-regular fa-user"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-4 px-6 font-bold text-brand-blue">{{ $guru->nama }}</td>
                                <td class="py-4 px-6 font-medium text-gray-600">{{ $guru->nip ?? '-' }}</td>
                                <td class="py-4 px-6">
                                    @if(str_contains(strtolower($guru->jabatan), 'kepala'))
                                        <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-xs font-semibold">{{ $guru->jabatan }}</span>
                                    @elseif(str_contains(strtolower($guru->jabatan), 'mapel'))
                                        <span class="bg-[#86efac] text-green-800 px-3 py-1 rounded-full text-xs font-semibold">{{ $guru->jabatan }}</span>
                                    @else
                                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">{{ $guru->jabatan ?? 'Guru' }}</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-gray-600">{{ $guru->mapel ?? '-' }}</td>
                                <td class="py-4 px-6 text-center flex justify-center gap-4 mt-2">
                                    <a href="{{ route('guru.edit', $guru->id) }}" class="text-brand-blue hover:opacity-70 transition"><i class="fa-solid fa-pen"></i></a>
                                    
                                    <form action="{{ route('guru.destroy', $guru->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data guru ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:opacity-70 transition"><i class="fa-regular fa-trash-can"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-gray-500 font-medium">
                                    Belum ada data guru yang ditambahkan.
                                </td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                <div class="p-5 border-t border-gray-200 bg-white">
                    {{ $gurus->links('pagination::tailwind') }}
                </div>

            </div>

        </main>
    </div>

</body>
</html>