<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa - {{ $siswa->nama }} - SD N 2 Parikesit</title>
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

    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">
        
        <a href="/siswa" class="inline-flex items-center gap-2 text-gray-600 font-semibold mb-8 hover:text-gray-900 transition">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Data Siswa
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-16">
            
            <div class="lg:col-span-4 relative rounded-2xl overflow-hidden shadow-md h-[450px]">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($siswa->nama) }}&size=800&background=random" alt="{{ $siswa->nama }}" class="w-full h-full object-cover">
                <div class="absolute bottom-6 left-6 bg-white/90 backdrop-blur-sm px-4 py-2 rounded-full text-sm font-bold text-gray-800 shadow-lg flex items-center gap-2">
                    <i class="fa-solid fa-user-graduate text-brand-green"></i> Siswa Aktif
                </div>
            </div>

            <div class="lg:col-span-8 flex flex-col gap-6">
                <div class="bg-brand-blue rounded-2xl p-8 md:p-10 flex-grow shadow-sm flex flex-col justify-center">
                    <span class="text-blue-200 text-sm font-bold tracking-widest uppercase mb-2">KELAS {{ $siswa->kelas }}</span>
                    <h1 class="text-4xl md:text-5xl font-bold text-white mb-8 tracking-tight">{{ $siswa->nama }}</h1>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-blue-100 mb-6">
                        <div>
                            <p class="text-xs text-blue-300 font-semibold uppercase">NISN</p>
                            <p class="font-medium">{{ $siswa->nisn }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-blue-300 font-semibold uppercase">Jenis Kelamin</p>
                            <p class="font-medium">{{ $siswa->jk }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-blue-300 font-semibold uppercase">Tempat, Tanggal Lahir</p>
                            <p class="font-medium">{{ $siswa->tempat_lahir }}, {{ \Carbon\Carbon::parse($siswa->tgl_lahir)->format('d F Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-blue-300 font-semibold uppercase">Agama</p>
                            <p class="font-medium">{{ $siswa->agama }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-xs text-blue-300 font-semibold uppercase">Alamat</p>
                            <p class="font-medium">{{ $siswa->alamat }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm flex items-center gap-5">
                        <div class="w-14 h-14 rounded-full bg-[#dcfce7] text-[#16a34a] flex items-center justify-center text-2xl flex-shrink-0">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-bold tracking-wider uppercase mb-1">TAHUN MASUK</p>
                            <p class="text-2xl font-extrabold text-brand-blue font-serif">{{ $siswa->tahun_masuk }}</p>
                        </div>
                    </div>
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm flex items-center gap-5">
                        <div class="w-14 h-14 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-2xl flex-shrink-0">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-bold tracking-wider uppercase mb-1">STATUS</p>
                            <p class="text-2xl font-extrabold text-brand-blue font-serif">{{ $siswa->status }}</p>
                        </div>
                    </div>
                </div>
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