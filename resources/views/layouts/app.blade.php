<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SD N 2 Parikesit</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-gray-800 text-white flex items-center justify-center rounded">🎓</div>
                    <span class="font-bold text-xl text-gray-900">SD N 2 Parikesit</span>
                </div>
                <div class="hidden md:flex space-x-8 items-center text-sm font-medium">
                    <a href="#" class="text-brand-green border-b-2 border-brand-green pb-1">Beranda</a>
                    <a href="#" class="text-gray-500 hover:text-gray-900 transition">Profil</a>
                    <a href="#" class="text-gray-500 hover:text-gray-900 transition">Guru</a>
                    <a href="#" class="text-gray-500 hover:text-gray-900 transition">Siswa</a>
                    <a href="#" class="text-gray-500 hover:text-gray-900 transition">Fasilitas</a>
                    <a href="#" class="text-gray-500 hover:text-gray-900 transition">Galeri</a>
                    <a href="#" class="bg-brand-green text-white px-6 py-2 rounded-md hover:bg-green-700 transition">Kontak</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-[#1A202C] text-gray-300 py-12 text-sm mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-6 h-6 bg-white text-gray-800 flex items-center justify-center rounded">🎓</div>
                    <h3 class="text-white font-bold text-lg">SD N 2 Parikesit</h3>
                </div>
                <p class="text-gray-400">Unggul dalam Prestasi, Santun dalam Budi Pekerti.</p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">Tautan Cepat</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="#" class="hover:text-white">Sejarah</a></li>
                    <li><a href="#" class="hover:text-white">Visi Misi</a></li>
                    <li><a href="#" class="hover:text-white">Jadwal Pelajaran</a></li>
                    <li><a href="#" class="hover:text-white">Fasilitas</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">Kontak</h4>
                <ul class="space-y-2 text-gray-400">
                    <li>📍 Jl. Pendidikan No. 123, Parikesit</li>
                    <li>📞 (021) 555-0123</li>
                    <li>✉️ info@sdn2parikesit.sch.id</li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pt-8 border-t border-gray-700 text-center text-gray-500">
            © 2024 SD N 2 Parikesit. Unggul dalam Prestasi, Santun dalam Budi Pekerti.
        </div>
    </footer>

</body>
</html>