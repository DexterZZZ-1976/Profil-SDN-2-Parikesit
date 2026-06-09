<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Guru - SD N 2 Parikesit</title>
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
<body class="bg-[#F9FAFB] text-gray-800 font-sans antialiased min-h-screen flex flex-col">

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
        
        <a href="/guru" class="inline-flex items-center gap-2 text-brand-blue font-semibold mb-8 hover:underline">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Guru
        </a>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
            
            <div class="md:col-span-4 flex flex-col gap-6">
                <div class="bg-white rounded-2xl p-8 border border-gray-200 shadow-sm text-center">
                    <div class="w-32 h-32 mx-auto rounded-full overflow-hidden border-4 border-gray-50 shadow-sm mb-6">
                        <img src="{{ $guru->foto ? asset('storage/'.$guru->foto) : 'https://ui-avatars.com/api/?name='.urlencode($guru->nama).'&background=E5E7EB&color=4B5563&size=250' }}" alt="{{ $guru->nama }}" class="w-full h-full object-cover object-top">
                    </div>
                    
                    <h2 class="text-xl font-bold text-brand-blue mb-1">{{ $guru->nama }}</h2>
                    <p class="text-gray-500 mb-6">{{ $guru->jabatan ?? 'Tenaga Pendidik' }}</p>
                    
                    <div class="inline-flex items-center gap-2 bg-[#d1fae5] text-[#047857] px-4 py-1.5 rounded-full text-sm font-semibold">
                        <div class="w-2 h-2 rounded-full bg-[#047857]"></div>
                        Aktif Mengajar
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                    <a href="mailto:{{ $guru->email ?? '#' }}" class="w-full bg-brand-blue text-white py-3.5 rounded-xl font-semibold flex justify-center items-center gap-3 hover:bg-opacity-90 transition shadow-sm mb-4">
                        <i class="fa-regular fa-envelope text-lg"></i> Kirim Email
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $guru->whatsapp) }}" target="_blank" class="w-full bg-white border-2 border-[#25D366] text-[#25D366] py-3.5 rounded-xl font-semibold flex justify-center items-center gap-3 hover:bg-[#25D366] hover:text-white transition">
                        <i class="fa-brands fa-whatsapp text-lg"></i> Hubungi WhatsApp
                    </a>
                </div>
            </div>

            <div class="md:col-span-4">
                <div class="bg-white rounded-2xl p-8 border border-gray-200 shadow-sm h-full">
                    <h3 class="text-xl font-bold text-brand-blue mb-4">Informasi Pegawai</h3>
                    <div class="w-full border-t border-gray-200 mb-6"></div>

                    <div class="mb-5">
                        <p class="text-sm text-gray-500 mb-1">NIP (Nomor Induk Pegawai)</p>
                        <p class="text-lg font-medium text-gray-900">{{ $guru->nip ?? '-' }}</p>
                    </div>

                    <div class="mb-5">
                        <p class="text-sm text-gray-500 mb-1">Jabatan Struktural</p>
                        <p class="text-lg font-medium text-gray-900">{{ $guru->jabatan ?? '-' }}</p>
                    </div>

                    <div class="mb-5">
                        <p class="text-sm text-gray-500 mb-1">Pendidikan Terakhir</p>
                        <p class="text-lg font-medium text-gray-900 leading-snug">{{ $guru->pendidikan ?? '-' }}</p>
                    </div>

                    <div class="mb-5">
                        <p class="text-sm text-gray-500 mb-1">Mata Pelajaran Utama</p>
                        <p class="text-lg font-medium text-gray-900">{{ $guru->mapel ?? '-' }}</p>
                    </div>

                    <div class="mb-5">
                        <p class="text-sm text-gray-500 mb-1">Nomor WhatsApp</p>
                        <p class="text-lg font-medium text-gray-900 flex items-center gap-2">
                            {{ $guru->whatsapp ?? '-' }} 
                            @if($guru->whatsapp) <i class="fa-brands fa-whatsapp text-green-500"></i> @endif
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Email Dinas</p>
                        <p class="text-lg font-medium text-gray-900">{{ $guru->email ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="md:col-span-4">
                <div class="bg-white rounded-2xl p-8 border border-gray-200 shadow-sm h-full">
                    <h3 class="text-xl font-bold text-brand-blue mb-4">Tugas Akademik Saat Ini</h3>
                    <div class="w-full border-t border-gray-200 mb-6"></div>

                    @if($guru->tugas_akademik && count($guru->tugas_akademik) > 0)
                        @foreach($guru->tugas_akademik as $tugas)
                        <div class="bg-gray-50 rounded-xl p-5 border border-gray-100 mb-4">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center text-brand-blue flex-shrink-0">
                                    <i class="fa-solid fa-book-open text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900">{{ $tugas['kelas'] ?? '-' }}</h4>
                                    <p class="text-gray-600 text-sm">{{ $tugas['peran'] ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="border-t border-gray-200 pt-3">
                                <p class="text-xs text-gray-500">Tahun Ajaran {{ $tugas['ta'] ?? '-' }}</p>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-6">
                            <i class="fa-solid fa-folder-open text-4xl text-gray-300 mb-3"></i>
                            <p class="text-sm text-gray-500">Belum ada tugas akademik yang ditambahkan.</p>
                        </div>
                    @endif

                </div>
            </div>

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