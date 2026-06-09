@php
    // Menghitung jumlah data asli dari database
    $totalSiswa = 0; $totalGuru = 0; $totalPrestasi = 0; $totalFasilitas = 0;

    try { if(class_exists('\App\Models\Siswa')) { $totalSiswa = \App\Models\Siswa::count(); } } catch(\Exception $e) {}
    try { if(class_exists('\App\Models\Guru')) { $totalGuru = \App\Models\Guru::count(); } } catch(\Exception $e) {}
    try { if(class_exists('\App\Models\Prestasi')) { $totalPrestasi = \App\Models\Prestasi::count(); } } catch(\Exception $e) {}
    try { if(class_exists('\App\Models\Fasilitas')) { $totalFasilitas = \App\Models\Fasilitas::count(); } } catch(\Exception $e) {}
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SD N 2 Parikesit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-green': '#007A33',
                        'brand-blue': '#003366',
                        'footer-dark': '#1A202C',
                        'card-bg': '#F8FAFC'
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F9FAFB] text-gray-800 font-sans antialiased">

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
                    <a href="/" class="text-brand-green border-b-2 border-brand-green pb-1">Beranda</a>
                    <a href="/profil" class="text-gray-500 hover:text-gray-900 transition">Profil</a>
                    <a href="/guru" class="text-gray-500 hover:text-gray-900 transition">Guru</a>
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

    <section class="relative bg-brand-blue py-36 text-center text-white flex flex-col justify-center items-center overflow-hidden" 
             style="background-image: url('{{ $beranda->hero_bg ? asset('storage/' . $beranda->hero_bg) : 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?q=80&w=2000&auto=format&fit=crop' }}'); background-size: cover; background-position: center;">
        
        <div class="absolute inset-0 bg-brand-blue bg-opacity-80 mix-blend-multiply z-0"></div> 
        
        <div class="relative z-10 max-w-4xl mx-auto px-4 mt-8">
            <h1 class="text-4xl md:text-5xl font-bold mb-4 tracking-tight">
                {{ $beranda->hero_title ?? 'Selamat Datang di SD N 2 Parikesit' }}
            </h1>
            <p class="text-lg md:text-xl text-blue-100 mb-10 font-light">
                {{ $beranda->hero_subtitle ?? 'Unggul dalam Prestasi, Santun dalam Budi Pekerti.' }}
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20 -mt-16 mb-20">
        <div class="bg-white p-2 rounded-2xl shadow-xl border border-gray-100">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-0 divide-y md:divide-y-0 md:divide-x divide-gray-100">
                
                <div class="p-10 text-center flex flex-col items-center hover:bg-gray-50 transition rounded-l-xl">
                    <div class="w-14 h-14 bg-blue-50 text-brand-blue rounded-full flex items-center justify-center text-xl mb-5 shadow-sm border border-blue-100">
                        <i class="fa-solid fa-info"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $beranda->box1_title ?? 'Profil' }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $beranda->box1_desc ?? 'Informasi detail mengenai sejarah dan visi misi.' }}</p>
                </div>

                <div class="p-10 text-center flex flex-col items-center hover:bg-gray-50 transition">
                    <div class="w-14 h-14 bg-green-50 text-brand-green rounded-full flex items-center justify-center text-xl mb-5 shadow-sm border border-green-100">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $beranda->box2_title ?? 'Data Guru' }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $beranda->box2_desc ?? 'Kenali tenaga pendidik profesional kami.' }}</p>
                </div>

                <div class="p-10 text-center flex flex-col items-center hover:bg-gray-50 transition rounded-r-xl">
                    <div class="w-14 h-14 bg-gray-50 text-gray-600 rounded-full flex items-center justify-center text-xl mb-5 shadow-sm border border-gray-200">
                        <i class="fa-regular fa-calendar-days"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $beranda->box3_title ?? 'Jadwal' }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $beranda->box3_desc ?? 'Jadwal kegiatan akademik dan ekstrakurikuler.' }}</p>
                </div>

            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 mb-16">
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden flex flex-col md:flex-row">
            
            <div class="md:w-[40%] bg-gray-100">
                <img src="{{ $beranda->kepsek_img ? asset('storage/' . $beranda->kepsek_img) : 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=500&auto=format&fit=crop' }}" alt="Kepala Sekolah" class="w-full h-full object-cover object-top min-h-[400px]">
            </div>
            
            <div class="md:w-[60%] p-10 md:p-14 flex flex-col justify-center relative">
                <div class="text-brand-green font-bold text-xs tracking-widest uppercase mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-quote-left text-lg"></i> SAMBUTAN KEPALA SEKOLAH
                </div>
                <h2 class="text-3xl font-extrabold text-gray-900 mb-6 tracking-tight">
                    {{ $beranda->welcome_title ?? 'Membangun Generasi Cerdas & Berkarakter' }}
                </h2>
                <p class="text-gray-600 leading-relaxed mb-8 text-[15px]">
                    "{{ $beranda->welcome_text ?? 'Selamat datang di website resmi SD N 2 Parikesit. Kami berkomitmen untuk menyediakan lingkungan belajar yang aman, inovatif, dan berpusat pada perkembangan holistik setiap siswa.' }}"
                </p>
                <div>
                    <div class="font-bold text-gray-900 text-lg">{{ $beranda->welcome_name ?? 'Sukirno, S.Pd. SD' }}</div>
                    <div class="text-gray-500 text-sm mt-1">{{ $beranda->welcome_role ?? 'Kepala Sekolah SD N 2 Parikesit' }}</div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-brand-blue py-20 text-white text-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold mb-3 tracking-tight">Statistik Sekolah</h2>
            <p class="text-blue-200 mb-14 font-light text-sm">Gambaran ringkas komunitas belajar kami.</p>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-10 divide-x divide-blue-800/50">
                <div class="flex flex-col items-center">
                    <div class="text-[#00C853] text-4xl mb-5"><i class="fa-solid fa-face-smile"></i></div>
                    <div class="text-5xl font-extrabold mb-2 tracking-tight">{{ $totalSiswa > 0 ? $totalSiswa : ($beranda->stat_siswa ?? 0) }}</div>
                    <div class="text-blue-200 text-sm font-medium">Jumlah Siswa</div>
                </div>
                <div class="flex flex-col items-center">
                    <div class="text-[#00C853] text-4xl mb-5"><i class="fa-solid fa-graduation-cap"></i></div>
                    <div class="text-5xl font-extrabold mb-2 tracking-tight">{{ $totalGuru > 0 ? $totalGuru : ($beranda->stat_guru ?? 0) }}</div>
                    <div class="text-blue-200 text-sm font-medium">Jumlah Guru</div>
                </div>
                <div class="flex flex-col items-center">
                    <div class="text-[#00C853] text-4xl mb-5"><i class="fa-solid fa-trophy"></i></div>
                    <div class="text-5xl font-extrabold mb-2 tracking-tight">{{ $totalPrestasi > 0 ? $totalPrestasi : ($beranda->stat_prestasi ?? 0) }}</div>
                    <div class="text-blue-200 text-sm font-medium">Prestasi</div>
                </div>
                <div class="flex flex-col items-center">
                    <div class="text-[#00C853] text-4xl mb-5"><i class="fa-solid fa-building"></i></div>
                    <div class="text-5xl font-extrabold mb-2 tracking-tight">{{ $totalFasilitas > 0 ? $totalFasilitas : ($beranda->stat_fasilitas ?? 0) }}</div>
                    <div class="text-blue-200 text-sm font-medium">Fasilitas</div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-footer-dark text-gray-300 py-16 text-sm">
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