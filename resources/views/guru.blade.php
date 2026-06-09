<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenaga Pendidik - SD N 2 Parikesit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-green': '#007A33', // Hijau tombol & teks
                        'brand-blue': '#003366', // Biru gelap overlay & statistik
                        'footer-dark': '#1A202C', // Warna footer
                        'card-bg': '#F8FAFC' // Latar belakang abu terang
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F9FAFB] text-gray-800 font-sans antialiased flex flex-col min-h-screen">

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
                    <a href="/guru" class="text-brand-green border-b-2 border-brand-green pb-1">Guru</a>
                    <a href="/siswa" class="text-gray-500 hover:text-gray-900 transition">Siswa</a>
                    <a href="/fasilitas" class="text-gray-500 hover:text-gray-900 transition">Fasilitas</a>
                    <a href="/galeri" class="text-gray-500 hover:text-gray-900 transition whitespace-nowrap">Prestasi & Galeri</a>
                    <a href="/kontak" class="text-gray-500 hover:text-gray-900 transition">Contact</a>
                </div>

                <div class="flex-1 flex items-center justify-end">
                    <a href="/admin/login" class="bg-brand-green text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-green-700 transition shadow-sm text-sm flex items-center gap-2">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i> Login Admin
                    </a>
                </div>

            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 w-full">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h1 class="text-4xl font-extrabold text-brand-blue mb-4 tracking-tight">Tenaga Pendidik Kami</h1>
            <p class="text-gray-600 text-lg">Mengenal lebih dekat para pendidik berdedikasi yang membimbing dan menginspirasi siswa-siswi SD N 2 Parikesit setiap harinya.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            
            @forelse($gurus as $guru)
            <a href="{{ route('guru.show', $guru->id) }}" class="block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col hover:shadow-lg transition transform hover:-translate-y-1">
                <div class="h-80 bg-gray-200 relative">
                    <img src="{{ $guru->foto ? asset('storage/'.$guru->foto) : 'https://ui-avatars.com/api/?name='.urlencode($guru->nama).'&background=E5E7EB&color=4B5563&size=400' }}" alt="{{ $guru->nama }}" class="w-full h-full object-cover object-top">
                </div>
                <div class="p-6 flex-grow flex flex-col">
                    <span class="bg-blue-50 text-brand-blue text-xs font-bold px-3 py-1 rounded-full self-start mb-3">{{ $guru->jabatan ?? 'Guru' }}</span>
                    <h3 class="text-xl font-bold text-gray-900 mb-auto">{{ $guru->nama }}</h3>
                    <div class="border-t border-gray-100 mt-4 pt-4">
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fa-regular fa-bookmark w-4 text-center"></i> {{ $guru->mapel ?? '-' }}
                        </div>
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-full text-center py-10 text-gray-500 font-medium">
                Data Guru Belum Tersedia.
            </div>
            @endforelse

        </div>
    </main>

    <footer class="bg-footer-dark text-gray-300 py-16 text-sm w-full mt-auto">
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
                        <span>Jl. Dieng Km 23, Parikesit, Kec. Kejajar</span>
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