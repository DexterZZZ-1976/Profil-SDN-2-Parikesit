<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - SD N 2 Parikesit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 'brand-green': '#007A33', 'brand-blue': '#0A2540', 'bg-light': '#F8FAFC', 'form-bg': '#F4F7FB' },
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'sans-serif'], }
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
                    <a href="/siswa" class="text-gray-500 hover:text-gray-900 transition">Siswa</a>
                    <a href="/fasilitas" class="text-gray-500 hover:text-gray-900 transition">Fasilitas</a>
                    <a href="/galeri" class="text-gray-500 hover:text-gray-900 transition whitespace-nowrap">Prestasi & Galeri</a>
                    <a href="/kontak" class="text-brand-green border-b-2 border-brand-green pb-1">Kontak</a>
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
        
        <div class="max-w-3xl mb-12">
            <h1 class="text-4xl md:text-5xl font-extrabold text-brand-blue mb-4 tracking-tight">{{ $kontak->judul_kontak ?? 'Hubungi Kami' }}</h1>
            <p class="text-gray-600 leading-relaxed text-lg">
                {{ $kontak->deskripsi_kontak ?? 'Kami selalu terbuka untuk mendengar masukan, pertanyaan, atau saran dari Anda. Silakan hubungi kami melalui formulir di bawah ini atau kunjungi sekolah kami.' }}
            </p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl mb-8 flex items-center gap-3 shadow-sm">
                <i class="fa-solid fa-circle-check text-xl"></i>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-16">
            
            <div class="lg:col-span-7 bg-form-bg rounded-3xl p-8 md:p-10 border border-gray-200/60 shadow-sm">
                <h2 class="text-2xl font-bold text-brand-blue mb-8">Kirim Pesan</h2>
                
                <form action="{{ route('pesan.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nama" class="block text-sm font-semibold text-gray-900 mb-2">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" required class="w-full border border-gray-300 bg-white rounded-lg px-4 py-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-transparent transition" placeholder="Masukkan nama Anda">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">Alamat Email</label>
                            <input type="email" id="email" name="email" required class="w-full border border-gray-300 bg-white rounded-lg px-4 py-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-transparent transition" placeholder="email@contoh.com">
                        </div>
                    </div>

                    <div>
                        <label for="subjek" class="block text-sm font-semibold text-gray-900 mb-2">Subjek</label>
                        <input type="text" id="subjek" name="subjek" required class="w-full border border-gray-300 bg-white rounded-lg px-4 py-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-transparent transition" placeholder="Topik pesan Anda">
                    </div>

                    <div>
                        <label for="pesan" class="block text-sm font-semibold text-gray-900 mb-2">Pesan</label>
                        <textarea id="pesan" name="pesan" rows="5" required class="w-full border border-gray-300 bg-white rounded-lg px-4 py-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-green focus:border-transparent transition resize-none" placeholder="Tuliskan pesan Anda di sini..."></textarea>
                    </div>

                    <div>
                        <button type="submit" class="bg-brand-green text-white font-semibold px-8 py-3 rounded-lg hover:bg-green-800 transition flex items-center gap-2 shadow-sm">
                            Kirim Pesan <i class="fa-regular fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-5 flex flex-col gap-6">
                
                <div class="bg-brand-blue rounded-3xl p-8 md:p-10 shadow-md text-white">
                    <h2 class="text-2xl font-bold mb-8">Informasi Kontak</h2>
                    
                    <div class="space-y-8">
                        <div class="flex items-start gap-5">
                            <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-[#4ade80] text-xl flex-shrink-0">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <p class="text-blue-200 text-sm mb-1">Alamat Lengkap</p>
                                <p class="font-medium leading-relaxed">{!! nl2br(e($kontak->alamat ?? "Jl. Pendidikan No. 123,\nParikesit, Jawa Tengah")) !!}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-5">
                            <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-[#4ade80] text-xl flex-shrink-0">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <p class="text-blue-200 text-sm mb-1">Nomor Telepon</p>
                                <p class="font-medium leading-relaxed">{{ $kontak->telepon ?? '(0274) 123-4567' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-5">
                            <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-[#4ade80] text-xl flex-shrink-0">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <p class="text-blue-200 text-sm mb-1">Email Resmi</p>
                                <p class="font-medium leading-relaxed">{{ $kontak->email ?? 'info@sdn2parikesit.sch.id' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-2">
                    <a href="{{ $kontak->instagram_url ?? '#' }}" target="_blank" class="bg-white rounded-2xl p-4 border border-gray-200 shadow-sm flex items-center gap-4 hover:shadow-md transition">
                        <div class="bg-gray-100 w-10 h-10 rounded-lg flex items-center justify-center text-pink-600 text-xl"><i class="fa-brands fa-instagram"></i></div>
                        <span class="font-bold text-gray-800 text-sm">Instagram</span>
                    </a>
                    <a href="{{ $kontak->facebook_url ?? '#' }}" target="_blank" class="bg-white rounded-2xl p-4 border border-gray-200 shadow-sm flex items-center gap-4 hover:shadow-md transition">
                        <div class="bg-gray-100 w-10 h-10 rounded-lg flex items-center justify-center text-blue-600 text-xl"><i class="fa-brands fa-facebook-f"></i></div>
                        <span class="font-bold text-gray-800 text-sm">Facebook</span>
                    </a>
                    <a href="{{ $kontak->youtube_url ?? '#' }}" target="_blank" class="bg-white rounded-2xl p-4 border border-gray-200 shadow-sm flex items-center gap-4 hover:shadow-md transition">
                        <div class="bg-gray-100 w-10 h-10 rounded-lg flex items-center justify-center text-red-600 text-xl"><i class="fa-brands fa-youtube"></i></div>
                        <span class="font-bold text-gray-800 text-sm">YouTube</span>
                    </a>
                    <a href="{{ $kontak->tiktok_url ?? '#' }}" target="_blank" class="bg-white rounded-2xl p-4 border border-gray-200 shadow-sm flex items-center gap-4 hover:shadow-md transition">
                        <div class="bg-gray-100 w-10 h-10 rounded-lg flex items-center justify-center text-gray-900 text-xl"><i class="fa-brands fa-tiktok"></i></div>
                        <span class="font-bold text-gray-800 text-sm">TikTok</span>
                    </a>
                </div>

            </div>
        </div>

        <div class="relative w-full h-[350px] md:h-[400px] rounded-3xl overflow-hidden shadow-sm bg-gray-200">
            <img src="{{ $kontak->map_image ? asset('storage/' . $kontak->map_image) : 'https://images.unsplash.com/photo-1524661135-423995f22d0b?q=80&w=1200&auto=format&fit=crop' }}" alt="Peta Lokasi" class="w-full h-full object-cover">
            
            <a href="{{ $kontak->map_url ?? '#' }}" target="_blank" class="absolute bottom-6 left-6 bg-white px-5 py-3 rounded-xl shadow-lg font-bold text-sm text-gray-800 flex items-center gap-3 hover:bg-gray-50 transition">
                <i class="fa-solid fa-location-arrow text-brand-blue text-lg"></i> Lihat di Google Maps
            </a>
        </div>

    </main>

    <footer class="bg-[#1A202C] text-gray-300 py-16 text-sm w-full mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-12 gap-8">
            <div class="md:col-span-5 pr-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="text-white text-2xl"><i class="fa-solid fa-graduation-cap"></i></div>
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
                    <li class="flex items-start gap-3"><i class="fa-solid fa-location-dot mt-1 text-gray-500"></i><span>{{ $kontak->alamat ?? 'Jl. Pendidikan No. 123, Parikesit' }}</span></li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-phone text-gray-500"></i><span>{{ $kontak->telepon ?? '(021) 555-0123' }}</span></li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-envelope text-gray-500"></i><span>{{ $kontak->email ?? 'info@sdn2parikesit.sch.id' }}</span></li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 pt-8 border-t border-gray-700 text-center text-gray-500 text-xs">
            © 2024 SD N 2 Parikesit. Unggul dalam Prestasi, Santun dalam Budi Pekerti.
        </div>
    </footer>
</body>
</html>