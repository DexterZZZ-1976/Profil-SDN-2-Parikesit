<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prestasi Unggulan - SD N 2 Parikesit</title>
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
                <a href="/" class="flex items-center gap-3">
                    <div class="text-[#002855] text-2xl">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <span class="font-bold text-xl text-gray-900 tracking-tight">SD N 2 Parikesit</span>
                </a>
                <div class="hidden md:flex space-x-8 items-center text-sm font-semibold">
                    <a href="/" class="text-gray-500 hover:text-gray-900 transition">Beranda</a>
                    <a href="/profil" class="text-gray-500 hover:text-gray-900 transition">Profil</a>
                    <a href="/guru" class="text-gray-500 hover:text-gray-900 transition">Guru</a>
                    <a href="/siswa" class="text-gray-500 hover:text-gray-900 transition">Siswa</a>
                    <a href="/fasilitas" class="text-gray-500 hover:text-gray-900 transition">Fasilitas</a>
                    <a href="/galeri" class="text-brand-green border-b-2 border-brand-green pb-1">Prestasi & Galeri</a>
                    <a href="/kontak" class="text-gray-500 hover:text-gray-900 transition">Kontak</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16 w-full">
        
        <div class="text-center max-w-4xl mx-auto mb-16">
            <h1 class="text-4xl md:text-5xl font-extrabold text-brand-blue mb-6 tracking-tight">Prestasi Unggulan</h1>
            <p class="text-gray-600 leading-relaxed text-lg">
                Dedikasi, kerja keras, dan doa adalah kunci dari setiap keberhasilan. Halaman ini merupakan rekam jejak kebanggaan kami menampilkan deretan prestasi unggulan siswa-siswi yang telah mengharumkan nama sekolah di berbagai ajang kompetisi baik akademik maupun non-akademik.
            </p>
        </div>

        @php
            // Membagi data prestasi ke dalam beberapa bagian desain
            $highlightPrestasi = $prestasis->first(); // 1 Item pertama untuk kartu besar
            $grid4Prestasi = $prestasis->slice(1, 4); // 4 Item berikutnya untuk grid 4 kolom
            $grid2Prestasi = $prestasis->slice(5);    // Sisa item untuk grid 2 kolom di bawah
        @endphp

        @if($prestasis->isEmpty())
            <div class="text-center py-20 bg-white rounded-2xl border border-gray-200 shadow-sm">
                <i class="fa-solid fa-trophy text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-500">Belum ada data prestasi</h3>
                <p class="text-gray-400 mt-2">Data prestasi siswa akan muncul di sini setelah ditambahkan melalui admin panel.</p>
            </div>
        @else

            <!-- 1. Prestasi Utama (Highlight Card) -->
            @if($highlightPrestasi)
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden flex flex-col md:flex-row mb-10 group">
                <div class="w-full md:w-3/5 h-[300px] md:h-[500px] bg-gray-200 relative overflow-hidden">
                    <img src="{{ asset('storage/' . $highlightPrestasi->foto) }}" alt="{{ $highlightPrestasi->judul_prestasi }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                    
                    @if($highlightPrestasi->kategori)
                    <div class="absolute top-4 left-4 bg-green-700 text-white px-4 py-1.5 rounded-full text-xs font-bold shadow-sm z-10">
                        <i class="fa-solid fa-award mr-1"></i> {{ $highlightPrestasi->kategori }}
                    </div>
                    @endif
                </div>
                <div class="w-full md:w-2/5 p-8 md:p-12 flex flex-col justify-center relative">
                    @if($highlightPrestasi->tingkat)
                    <span class="text-brand-blue text-xs font-bold tracking-wider uppercase mb-2 block">{{ $highlightPrestasi->tingkat }}</span>
                    @endif
                    
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">{{ $highlightPrestasi->judul_prestasi }}</h2>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        {{ $highlightPrestasi->deskripsi }}
                    </p>
                </div>
            </div>
            @endif

            <!-- 2. Grid 4 Kolom (Prestasi 2 - 5) -->
            @if($grid4Prestasi->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                @foreach($grid4Prestasi as $prestasi)
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition group">
                    <div class="h-48 bg-gray-200 relative overflow-hidden">
                        <img src="{{ asset('storage/' . $prestasi->foto) }}" alt="{{ $prestasi->judul_prestasi }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                        @if($prestasi->kategori)
                        <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-gray-800 px-3 py-1 rounded-full text-[10px] font-bold shadow-sm">
                            {{ $prestasi->kategori }}
                        </div>
                        @endif
                    </div>
                    <div class="p-6 flex-grow flex flex-col">
                        @if($prestasi->tingkat)
                        <span class="text-brand-blue text-[10px] font-bold tracking-wider uppercase mb-1 block">{{ $prestasi->tingkat }}</span>
                        @endif
                        <h3 class="text-xl font-bold text-gray-900 mb-2 leading-tight">{{ $prestasi->judul_prestasi }}</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">{{ Str::limit($prestasi->deskripsi, 100) }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <!-- 3. Grid 2 Kolom (Sisa Prestasi) -->
            @if($grid2Prestasi->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-16">
                @foreach($grid2Prestasi as $prestasi)
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition group">
                    <div class="h-64 bg-gray-200 relative overflow-hidden">
                        <img src="{{ asset('storage/' . $prestasi->foto) }}" alt="{{ $prestasi->judul_prestasi }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                        @if($prestasi->kategori)
                        <div class="absolute top-4 left-4 bg-brand-blue text-white px-3 py-1.5 rounded-full text-xs font-bold shadow-sm">
                            {{ $prestasi->kategori }}
                        </div>
                        @endif
                    </div>
                    <div class="p-6 md:p-8 flex-grow flex flex-col">
                        @if($prestasi->tingkat)
                        <span class="text-brand-green text-xs font-bold tracking-wider uppercase mb-1 block">{{ $prestasi->tingkat }}</span>
                        @endif
                        <h3 class="text-xl md:text-2xl font-bold text-gray-900 mb-3">{{ $prestasi->judul_prestasi }}</h3>
                        <p class="text-gray-600 leading-relaxed">{{ Str::limit($prestasi->deskripsi, 180) }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

        @endif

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