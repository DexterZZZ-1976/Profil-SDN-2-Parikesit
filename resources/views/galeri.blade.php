<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Sekolah - SD N 2 Parikesit</title>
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

    <!-- NAVBAR -->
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
                    <a href="/siswa" class="text-gray-500 hover:text-gray-900 transition">Siswa</a>
                    <a href="/fasilitas" class="text-gray-500 hover:text-gray-900 transition">Fasilitas</a>
                    <a href="/galeri" class="text-brand-green border-b-2 border-brand-green pb-1 whitespace-nowrap">Prestasi & Galeri</a>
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

    <!-- KONTEN UTAMA -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16 w-full">
        
        <!-- Header Halaman -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h1 class="text-4xl md:text-5xl font-extrabold text-brand-blue mb-4 tracking-tight">Prestasi & Galeri Sekolah</h1>
            <p class="text-gray-600 leading-relaxed text-lg">
                Jelajahi momen-momen berharga, pencapaian gemilang, dan galeri kegiatan yang dilakukan di SD N 2 Parikesit.
            </p>
        </div>

        <!-- SECTION 1: Prestasi Unggulan -->
        <div class="mb-20">
            <div class="flex justify-between items-end mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-brand-blue">Prestasi Unggulan</h2>
                <a href="/galeri/prestasi" class="text-brand-blue font-semibold hover:text-brand-green transition flex items-center gap-2 text-sm md:text-base">
                    Lihat Semua <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            @if($prestasis->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-10 text-center">
                    <i class="fa-solid fa-trophy text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500 font-medium">Belum ada data prestasi yang ditambahkan.</p>
                </div>
            @else
                <!-- Grid Prestasi -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($prestasis as $index => $prestasi)
                        @if($index == 0)
                            <div class="md:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden flex flex-col md:flex-row hover:shadow-md transition">
                                <div class="w-full md:w-[45%] h-64 md:h-auto bg-gray-200 relative">
                                    <img src="{{ asset('storage/' . $prestasi->foto) }}" class="w-full h-full object-cover">
                                    @if($prestasi->kategori)
                                    <div class="absolute top-4 left-4 bg-green-700 text-white px-3 py-1 rounded-full text-xs font-bold shadow-sm">{{ $prestasi->kategori }}</div>
                                    @endif
                                </div>
                                <div class="w-full md:w-[55%] p-8 md:p-10 flex flex-col justify-center">
                                    <span class="text-brand-blue text-xs font-bold tracking-wider uppercase mb-2">{{ $prestasi->tingkat }}</span>
                                    <h3 class="text-2xl font-bold text-brand-blue mb-4 leading-snug">{{ $prestasi->judul_prestasi }}</h3>
                                    <p class="text-gray-600 mb-6 leading-relaxed">{{ Str::limit($prestasi->deskripsi, 120) }}</p>
                                </div>
                            </div>
                        @else
                            <div class="md:col-span-1 bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition">
                                <div class="h-48 bg-gray-200 relative">
                                    <img src="{{ asset('storage/' . $prestasi->foto) }}" class="w-full h-full object-cover">
                                </div>
                                <div class="p-6 md:p-8 flex-grow flex flex-col">
                                    <span class="text-brand-blue text-xs font-bold tracking-wider uppercase mb-2">{{ $prestasi->tingkat }}</span>
                                    <h3 class="text-xl font-bold text-brand-blue mb-3">{{ $prestasi->judul_prestasi }}</h3>
                                    <p class="text-gray-600 text-sm leading-relaxed">{{ Str::limit($prestasi->deskripsi, 80) }}</p>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        <!-- SECTION 2: Galeri Kegiatan (Bento Grid) -->
        <div class="mb-16">
            <div class="flex justify-between items-end mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-brand-blue">Galeri Kegiatan</h2>
                <a href="/galeri/kegiatan" class="text-brand-blue font-semibold hover:text-brand-green transition flex items-center gap-2 text-sm md:text-base">
                    Lihat Semua <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            @if($kegiatans->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-10 text-center">
                    <i class="fa-regular fa-images text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500 font-medium">Belum ada data galeri kegiatan yang ditambahkan.</p>
                </div>
            @else
                <!-- Bento Grid Layout -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6 auto-rows-[200px] md:auto-rows-[250px]">
                    @foreach($kegiatans as $index => $kegiatan)
                        @php
                            // Logika cerdas untuk mempertahankan ukuran kotak Bento Grid
                            $class = match($index) {
                                0 => 'md:col-span-2 md:row-span-2',
                                1 => 'md:col-span-1 md:row-span-1',
                                2 => 'md:col-span-1 md:row-span-2',
                                3 => 'md:col-span-1 md:row-span-1',
                                4 => 'md:col-span-2 md:row-span-1',
                                default => 'md:col-span-1 md:row-span-1'
                            };
                        @endphp
                        <div class="{{ $class }} relative rounded-2xl overflow-hidden group">
                            <img src="{{ asset('storage/' . $kegiatan->foto) }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0A2540]/90 via-[#0A2540]/30 to-transparent"></div>
                            <h3 class="absolute bottom-6 left-6 text-xl font-bold text-white z-10">{{ $kegiatan->nama_kegiatan }}</h3>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </main>

    <!-- FOOTER -->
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
                    <li><a href="/fasilitas" class="hover:text-white transition">Fasilitas</a></li>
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