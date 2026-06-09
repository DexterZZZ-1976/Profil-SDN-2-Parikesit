@php
    // Mengambil data user yang sedang login
    $user = auth()->user() ?? \App\Models\User::first();
    
    // Mengambil jumlah pesan yang belum dibaca untuk notifikasi
    $unreadCount = \App\Models\Pesan::where('is_read', false)->count();

    // Inisialisasi variabel statistik
    $totalSiswa = 0; $siswaL = 0; $siswaP = 0;
    $totalGuru = 0;

    // Menghitung data Siswa (jika tabel siswas sudah ada di database)
    try {
        if(class_exists('\App\Models\Siswa')) {
            $totalSiswa = \App\Models\Siswa::count();
            
            // Menggunakan LIKE 'L%' akan menangkap: L, Laki-laki, laki, Laki-Laki
            // Menggunakan LIKE 'P%' akan menangkap: P, Perempuan, perempuan, PR
            $siswaL = \App\Models\Siswa::where('jk', 'LIKE', 'L%')->count();
            $siswaP = \App\Models\Siswa::where('jk', 'LIKE', 'P%')->count();
        }
    } catch(\Exception $e) {}

    // Menghitung data Guru (jika tabel gurus sudah ada di database)
    try {
        if(class_exists('\App\Models\Guru')) {
            $totalGuru = \App\Models\Guru::count();
        }
    } catch(\Exception $e) {}

    // Mengambil aktivitas terbaru (Campuran Prestasi & Pesan Masuk)
    $latestPrestasi = collect();
    $latestPesan = collect();
    try {
        if(class_exists('\App\Models\Prestasi')) {
            $latestPrestasi = \App\Models\Prestasi::latest()->take(2)->get();
        }
        if(class_exists('\App\Models\Pesan')) {
            $latestPesan = \App\Models\Pesan::latest()->take(3)->get();
        }
    } catch(\Exception $e) {}
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SD N 2 Parikesit</title>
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
            <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 bg-sidebar-active text-gray-900 rounded-lg transition font-semibold shadow-sm">
                <i class="fa-solid fa-border-all w-5"></i> Dashboard
            </a>
            <a href="/admin/beranda-edit" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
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
            <div class="flex items-center gap-8 w-1/2">
                <h2 class="text-xl font-bold text-brand-blue">Dashboard</h2>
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
                    @if($unreadCount > 0)
                    <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
                    @endif
                </button>
                <button class="text-gray-500 hover:text-brand-blue transition">
                    <i class="fa-regular fa-circle-question text-xl"></i>
                </button>
                <div class="h-8 w-px bg-gray-300"></div>
                
                <a href="/admin/pengaturan" class="flex items-center gap-3 cursor-pointer hover:bg-gray-50 px-2 py-1 rounded-lg transition">
                    <img src="{{ $user && $user->foto ? asset('storage/'.$user->foto) : 'https://ui-avatars.com/api/?name='.urlencode($user->name ?? 'Admin').'&background=E5E7EB&color=4B5563' }}" alt="Admin" class="w-9 h-9 rounded-full border border-gray-200 object-cover">
                    <span class="text-sm font-semibold text-gray-700">{{ $user->name ?? 'Admin Utama' }}</span>
                </a>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl border border-gray-200 p-6 flex items-center gap-4 shadow-sm">
                    <div class="w-14 h-14 rounded-full bg-brand-blue text-white flex items-center justify-center text-xl flex-shrink-0">
                        <i class="fa-solid fa-user-group"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">TOTAL SISWA</p>
                        <p class="text-3xl font-bold text-brand-blue leading-none">{{ $totalSiswa }}</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl border border-gray-200 p-6 flex items-center gap-4 shadow-sm">
                    <div class="w-14 h-14 rounded-full bg-gray-500 text-white flex items-center justify-center text-xl flex-shrink-0">
                        <i class="fa-solid fa-restroom"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">RASIO L/P</p>
                        <p class="text-2xl font-bold text-brand-blue leading-none">{{ $siswaL }} L <span class="text-gray-300 mx-1">/</span> {{ $siswaP }} P</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-6 flex items-center gap-4 shadow-sm">
                    <div class="w-14 h-14 rounded-full bg-blue-100 text-blue-500 flex items-center justify-center text-xl flex-shrink-0">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">TOTAL GURU</p>
                        <p class="text-3xl font-bold text-brand-blue leading-none">{{ $totalGuru }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-6 flex items-center gap-4 shadow-sm">
                    <div class="w-14 h-14 rounded-full bg-[#86efac] text-green-700 flex items-center justify-center text-xl flex-shrink-0">
                        <i class="fa-solid fa-door-open"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-1">KELAS AKTIF</p>
                        <p class="text-3xl font-bold text-brand-blue leading-none">6</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm flex flex-col h-96">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-brand-blue">Tingkat Kehadiran Siswa</h3>
                        <button class="flex items-center gap-2 border border-gray-300 rounded-lg px-4 py-2 text-sm text-gray-600 hover:bg-gray-50 transition">
                            Minggu Ini <i class="fa-solid fa-chevron-down text-xs"></i>
                        </button>
                    </div>
                    <div class="flex-1 p-6 flex items-end justify-around gap-4 pb-2">
                        <div class="flex flex-col items-center w-full">
                            <div class="w-full bg-brand-blue rounded-t-md h-[80%] hover:opacity-90 transition cursor-pointer"></div>
                            <span class="text-xs text-gray-500 mt-3 font-medium">Sen</span>
                        </div>
                        <div class="flex flex-col items-center w-full">
                            <div class="w-full bg-brand-blue rounded-t-md h-[95%] hover:opacity-90 transition cursor-pointer"></div>
                            <span class="text-xs text-gray-500 mt-3 font-medium">Sel</span>
                        </div>
                        <div class="flex flex-col items-center w-full">
                            <div class="w-full bg-brand-blue rounded-t-md h-[85%] hover:opacity-90 transition cursor-pointer"></div>
                            <span class="text-xs text-gray-500 mt-3 font-medium">Rab</span>
                        </div>
                        <div class="flex flex-col items-center w-full">
                            <div class="w-full bg-brand-blue rounded-t-md h-[90%] hover:opacity-90 transition cursor-pointer"></div>
                            <span class="text-xs text-gray-500 mt-3 font-medium">Kam</span>
                        </div>
                        <div class="flex flex-col items-center w-full">
                            <div class="w-full bg-brand-blue rounded-t-md h-[75%] hover:opacity-90 transition cursor-pointer"></div>
                            <span class="text-xs text-gray-500 mt-3 font-medium">Jum</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm flex flex-col h-96">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-brand-blue">Akses Cepat</h3>
                    </div>
                    <div class="p-6 flex flex-col gap-4">
                        <a href="/admin/prestasi/create" class="w-full bg-[#007A33] text-white font-semibold py-3.5 rounded-lg hover:bg-green-800 transition flex justify-center items-center gap-2 shadow-sm text-center">
                            <i class="fa-solid fa-trophy"></i> Tambah Prestasi Baru
                        </a>
                        <a href="/admin/kegiatan" class="w-full bg-white border border-gray-300 text-gray-700 font-semibold py-3.5 rounded-lg hover:bg-gray-50 transition flex justify-center items-center gap-2 text-center">
                            <i class="fa-regular fa-image"></i> Update Galeri Kegiatan
                        </a>
                        <a href="/admin/siswa/create" class="w-full bg-white border border-gray-300 text-gray-700 font-semibold py-3.5 rounded-lg hover:bg-gray-50 transition flex justify-center items-center gap-2 text-center">
                            <i class="fa-solid fa-user-plus"></i> Tambah Data Siswa
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mb-8">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-brand-blue">Aktivitas Sistem Terbaru</h3>
                    <a href="/admin/pesan" class="text-sm font-semibold text-brand-blue hover:text-brand-green transition">Cek Pesan Baru</a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 bg-gray-50/50">
                                <th class="py-4 px-6 text-sm font-bold text-gray-900 w-1/2">Aktivitas</th>
                                <th class="py-4 px-6 text-sm font-bold text-gray-900 w-1/4">Pengguna / Sumber</th>
                                <th class="py-4 px-6 text-sm font-bold text-gray-900 text-right w-1/4">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            
                            @foreach($latestPrestasi as $prestasi)
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                <td class="py-4 px-6 flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-[#86efac] text-green-700 flex items-center justify-center flex-shrink-0 shadow-sm">
                                        <i class="fa-solid fa-trophy"></i>
                                    </div>
                                    <span class="font-medium text-gray-800">Menambahkan data prestasi: {{ $prestasi->judul_prestasi }}</span>
                                </td>
                                <td class="py-4 px-6 text-gray-600">Admin</td>
                                <td class="py-4 px-6 text-gray-500 text-right">{{ $prestasi->created_at->diffForHumans() }}</td>
                            </tr>
                            @endforeach

                            @foreach($latestPesan as $pesan)
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                <td class="py-4 px-6 flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-500 flex items-center justify-center flex-shrink-0 shadow-sm">
                                        <i class="fa-regular fa-envelope"></i>
                                    </div>
                                    <span class="font-medium text-gray-800">Menerima pesan baru dengan subjek "{{ $pesan->subjek }}"</span>
                                </td>
                                <td class="py-4 px-6 text-gray-600">{{ $pesan->nama }}</td>
                                <td class="py-4 px-6 text-gray-500 text-right">{{ $pesan->created_at->diffForHumans() }}</td>
                            </tr>
                            @endforeach

                            @if($latestPrestasi->isEmpty() && $latestPesan->isEmpty())
                            <tr>
                                <td colspan="3" class="py-8 text-center text-gray-500">Belum ada aktivitas yang terekam di sistem.</td>
                            </tr>
                            @endif

                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

</body>
</html>