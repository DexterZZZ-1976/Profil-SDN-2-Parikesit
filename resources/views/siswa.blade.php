<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Data Siswa - SD N 2 Parikesit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-green': '#007A33',
                        'brand-blue': '#0A2540',
                        'bg-light': '#F8FAFC'
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-bg-light text-gray-800 font-sans antialiased min-h-screen flex flex-col">

    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <div class="flex-1 flex items-center justify-start gap-3">
                    <div class="text-brand-blue text-2xl">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <span class="font-bold text-xl text-gray-900 tracking-tight">SD N 2 Parikesit</span>
                </div>
                
                <div class="hidden md:flex flex-1 justify-center gap-5 lg:gap-8 items-center text-sm font-semibold">
                    <a href="/" class="text-gray-500 hover:text-gray-900 transition">Beranda</a>
                    <a href="/profil" class="text-gray-500 hover:text-gray-900 transition">Profil</a>
                    <a href="/guru" class="text-gray-500 hover:text-gray-900 transition">Guru</a>
                    <a href="/siswa" class="text-brand-green border-b-2 border-brand-green pb-1">Siswa</a>
                    <a href="/fasilitas" class="text-gray-500 hover:text-gray-900 transition">Fasilitas</a>
                    <a href="/galeri" class="text-gray-500 hover:text-gray-900 transition whitespace-nowrap">Prestasi & Galeri</a>
                    <a href="/kontak" class="text-gray-500 hover:text-gray-900 transition">Kontak</a>
                </div>

                <div class="flex-1 flex items-center justify-end">
                    <a href="/admin/login" class="bg-brand-green text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-green-700 transition shadow-sm text-sm flex items-center gap-2">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i> Login Admin
                    </a>
                </div>

            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16 w-full">
        
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h1 class="text-3xl md:text-4xl font-extrabold text-brand-blue mb-4 tracking-tight">Pusat Data Siswa</h1>
            <p class="text-gray-600 leading-relaxed text-lg">
                Transparansi informasi demografi dan statistik siswa SD N 2 Parikesit tahun ajaran 1945/1946. Kami berkomitmen menyajikan data yang akurat untuk mendukung lingkungan belajar yang inklusif.
            </p>
        </div>

        @php
            $totalSiswa = $siswas->count();
            $totalLaki = $siswas->where('jk', 'Laki-laki')->count();
            $totalPerempuan = $siswas->where('jk', 'Perempuan')->count();

            // Mencegah error pembagian dengan nol jika data kosong
            $persenLaki = $totalSiswa > 0 ? round(($totalLaki / $totalSiswa) * 100) : 0;
            $persenPerempuan = $totalSiswa > 0 ? round(($totalPerempuan / $totalSiswa) * 100) : 0;
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-10">
            
            <div class="lg:col-span-4 bg-white rounded-2xl p-8 border border-gray-200 shadow-sm flex flex-col items-center justify-center text-center">
                <div class="w-16 h-16 bg-green-50 text-brand-green rounded-full flex items-center justify-center text-2xl mb-4">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Total Siswa Aktif</h3>
                <div class="text-6xl font-extrabold text-brand-blue mb-4 tracking-tight">{{ $totalSiswa }}</div>
                <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-4 py-1.5 rounded-full">Tahun Ajaran 1945/1946</span>
            </div>

            <div class="lg:col-span-8 bg-white rounded-2xl p-8 border border-gray-200 shadow-sm flex flex-col justify-center">
                <div class="flex items-center gap-3 mb-8">
                    <i class="fa-solid fa-chart-pie text-brand-blue text-xl"></i>
                    <h3 class="text-xl font-bold text-brand-blue">Distribusi Jenis Kelamin</h3>
                </div>

                <div class="space-y-8">
                    <div>
                        <div class="flex justify-between items-end mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-brand-blue"></div>
                                <span class="font-bold text-gray-900">Laki-laki</span>
                                <span class="text-gray-500 text-sm">({{ $totalLaki }} Siswa)</span>
                            </div>
                            <span class="text-2xl font-bold text-brand-blue">{{ $persenLaki }}%</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-3.5">
                            <div class="bg-brand-blue h-3.5 rounded-full" style="width: {{ $persenLaki }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-end mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-brand-green"></div>
                                <span class="font-bold text-gray-900">Perempuan</span>
                                <span class="text-gray-500 text-sm">({{ $totalPerempuan }} Siswa)</span>
                            </div>
                            <span class="text-2xl font-bold text-brand-green">{{ $persenPerempuan }}%</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-3.5">
                            <div class="bg-brand-green h-3.5 rounded-full" style="width: {{ $persenPerempuan }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b">
                <h3 class="text-2xl font-bold text-brand-blue">
                    Data Siswa Aktif
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="p-4 text-left">No</th>
                            <th class="p-4 text-left">NISN</th>
                            <th class="p-4 text-left">Nama</th>
                            <th class="p-4 text-left">Jenis Kelamin</th>
                            <th class="p-4 text-left">Kelas</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($siswas as $index => $siswa)
                        <tr class="border-b">
                            <td class="p-4">{{ $index + 1 }}</td>
                            <td class="p-4">{{ $siswa->nisn }}</td>
                            <td class="p-4 font-semibold">
                                {{ $siswa->nama }}
                            </td>
                            <td class="p-4">
                                {{ $siswa->jk }}
                            </td>
                            <td class="p-4">
                                {{ $siswa->kelas }}
                            </td>
                            <td class="p-4 text-center">
                                <a href="{{ route('siswa.show',$siswa->id) }}"
                                class="bg-brand-blue text-white px-4 py-2 rounded-lg">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center p-8">
                                Belum ada data siswa
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <footer class="bg-[#1A202C] text-gray-300 py-16 text-sm w-full mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-12 gap-8">
            <div class="md:col-span-5 pr-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="text-white text-2xl">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <h3 class="text-white font-bold text-xl tracking-tight">SD N 2 Parikesit</h3>
                </div>
                <p class="text-gray-400 leading-relaxed max-w-sm">Unggul dalam Prestasi, Santun dalam Budi Pekerti.</p>
            </div>
            <div class="md:col-span-3">
                <h4 class="text-brand-green font-bold mb-6 text-base">Tautan Cepat</h4>
                <ul class="space-y-3 text-gray-400">
                    <li><a href="#" class="hover:text-white transition">Sejarah</a></li>
                    <li><a href="#" class="hover:text-white transition">Visi Misi</a></li>
                    <li><a href="#" class="hover:text-white transition">Jadwal Pelajaran</a></li>
                    <li><a href="#" class="hover:text-white transition">Fasilitas</a></li>
                </ul>
            </div>
            <div class="md:col-span-4">
                <h4 class="text-brand-green font-bold mb-6 text-base">Kontak</h4>
                <ul class="space-y-4 text-gray-400">
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot mt-1 text-gray-500"></i>
                        <span>Jl. Pendidikan No. 123, Parikesit</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-phone text-gray-500"></i>
                        <span>(021) 555-0123</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope text-gray-500"></i>
                        <span>info@sdn2parikesit.sch.id</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 pt-8 border-t border-gray-700 text-center text-gray-500 text-xs">
            © 2024 SD N 2 Parikesit. Unggul dalam Prestasi, Santun dalam Budi Pekerti.
        </div>
    </footer>

</body>
</html>