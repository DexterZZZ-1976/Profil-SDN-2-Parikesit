<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Sekolah - SD N 2 Parikesit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-green': '#007A33',
                        'brand-blue': '#002855',
                        'card-bg': '#ffffff',
                        'bg-light': '#F9FAFB'
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-bg-light text-gray-800 font-sans antialiased">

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
                    <a href="/profil" class="text-brand-green border-b-2 border-brand-green pb-1">Profil</a>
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

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20">
        
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight">Profil Sekolah</h1>
            <p class="text-gray-600 leading-relaxed text-lg">
                Mengenal lebih dekat sejarah, visi misi, dan struktur organisasi SD Negeri 2 Parikesit dalam membangun generasi penerus bangsa yang unggul dan berbudi pekerti.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-8">
            
            <div class="lg:col-span-4 bg-white p-8 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center text-center">
                <img src="{{ $profil->foto_kepsek ? asset('storage/' . $profil->foto_kepsek) : 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=250&auto=format&fit=crop' }}" alt="Kepala Sekolah" class="w-32 h-32 rounded-full object-cover object-top mb-4 border-4 border-gray-50 shadow-sm">
                
                <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $profil->nama_kepsek ?? 'Sukirno, S.Pd. SD' }}</h3>
                <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full mb-6">NIP. {{ $profil->nip_kepsek ?? '196904012006041012' }}</span>
                
                <div class="w-full border-t border-gray-100 mb-6 relative">
                    <div class="absolute left-1/2 -top-3 transform -translate-x-1/2 bg-white px-2 text-gray-300">
                        <i class="fa-solid fa-quote-left text-xl"></i>
                    </div>
                </div>
                
                <p class="text-gray-500 text-sm leading-relaxed italic">
                    "{{ $profil->quote_kepsek ?? 'Pendidikan adalah kunci untuk membuka pintu masa depan yang cerah. Kami berkomitmen memberikan yang terbaik untuk siswa-siswi kami.' }}"
                </p>
            </div>

            <div class="lg:col-span-8 bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex items-center gap-3 mb-8">
                    <div class="text-brand-blue text-2xl">
                        <i class="fa-regular fa-id-badge"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">Identitas Sekolah</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-8 gap-x-12">
                    <div class="border-b border-gray-100 pb-3">
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Nama Sekolah</p>
                        <p class="text-gray-900 font-semibold text-lg">{{ $profil->nama_sekolah ?? 'SD Negeri 2 Parikesit' }}</p>
                    </div>
                    <div class="border-b border-gray-100 pb-3">
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">NPSN</p>
                        <p class="text-gray-900 font-semibold text-lg">{{ $profil->npsn ?? '20306680' }}</p>
                    </div>
                    <div class="border-b border-gray-100 pb-3">
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Status Akreditasi</p>
                        <span class="inline-block bg-green-100 text-brand-green font-bold text-sm px-3 py-1 rounded-full mt-1">
                            {{ $profil->akreditasi ?? 'A (Unggul)' }}
                        </span>
                    </div>
                    <div class="border-b border-gray-100 pb-3">
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Tahun Berdiri</p>
                        <p class="text-gray-900 font-semibold text-lg">{{ $profil->tahun_berdiri ?? '1982' }}</p>
                    </div>
                    <div class="md:col-span-2 border-b border-gray-100 pb-3">
                        <p class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Alamat Lengkap</p>
                        <p class="text-gray-900 font-medium mt-1 flex items-start gap-2">
                            <i class="fa-solid fa-location-dot mt-1 text-gray-400"></i>
                            {{ $profil->alamat ?? 'Jl. Dieng Km 23, Parikesit, Kec. Kejajar' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-8 md:p-12 rounded-2xl shadow-sm border border-gray-100 mb-8">
            <div class="flex items-center gap-3 mb-8">
                <div class="bg-brand-blue text-white w-10 h-10 rounded flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Sejarah Singkat</h2>
            </div>

            <div class="columns-1 md:columns-2 gap-8 text-gray-600 leading-relaxed text-justify">
                @php
                    $defaultSejarah = "SD Negeri 2 Parikesit didirikan pada tahun 1982 sebagai respons atas meningkatnya kebutuhan akses pendidikan dasar bagi masyarakat di wilayah dataran tinggi Dieng, khususnya di Desa Parikesit. Pada awal berdirinya, sekolah ini hanya memiliki tiga ruang kelas permanen yang dibangun secara gotong royong oleh warga setempat bersama pemerintah daerah.\n\nSeiring berjalannya waktu dan meningkatnya kesadaran masyarakat akan pentingnya pendidikan, SD Negeri 2 Parikesit terus berkembang. Pada tahun 1995, sekolah ini mendapatkan bantuan rehabilitasi total dan penambahan ruang kelas baru, perpustakaan, serta ruang guru yang lebih memadai.\n\nMemasuki era milenium, SD Negeri 2 Parikesit mulai menorehkan berbagai prestasi, baik di tingkat kecamatan maupun kabupaten, khususnya dalam bidang olahraga dan seni budaya lokal. Hingga saat ini, sekolah terus bertransformasi mengadopsi kurikulum modern sambil tetap mempertahankan nilai-nilai kearifan lokal, menjadikannya salah satu sekolah dasar rujukan di Kecamatan Kejajar.";
                @endphp
                {!! nl2br(e($profil->sejarah ?? $defaultSejarah)) !!}
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            
            <div class="bg-brand-blue rounded-2xl p-10 md:p-12 relative overflow-hidden flex flex-col justify-center">
                <i class="fa-solid fa-eye absolute -bottom-10 -right-10 text-[180px] text-white opacity-10"></i>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-8 text-white">
                        <i class="fa-regular fa-eye text-2xl"></i>
                        <h2 class="text-2xl font-bold">Visi Sekolah</h2>
                    </div>
                    <p class="text-white text-3xl font-bold leading-tight">
                        "{{ $profil->visi ?? 'Terwujudnya Peserta Didik yang Bertaqwa, Berprestasi Tinggi, Berbudaya Lingkungan, dan Berwawasan Global.' }}"
                    </p>
                </div>
            </div>

            <div class="bg-white p-10 md:p-12 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                <div class="flex items-center gap-3 mb-8">
                    <div class="text-brand-green text-2xl">
                        <i class="fa-regular fa-flag"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">Misi Sekolah</h2>
                </div>
                
                <ul class="space-y-6">
                    @php
                        $defaultMisi = "Menanamkan keimanan dan ketaqwaan melalui pengamalan ajaran agama.\nMengoptimalkan proses pembelajaran dan bimbingan yang aktif, inovatif, kreatif, efektif, dan menyenangkan.\nMembina kemandirian peserta didik melalui kegiatan pembiasaan, kewirausahaan, dan pengembangan diri.\nMenumbuhkembangkan kecintaan terhadap lingkungan sekolah yang bersih, sehat, dan asri.";
                        $misiArray = explode("\n", $profil->misi ?? $defaultMisi);
                    @endphp
                    
                    @foreach($misiArray as $misiItem)
                        @if(trim($misiItem) != '')
                        <li class="flex items-start gap-4">
                            <div class="bg-green-50 text-brand-green w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fa-solid fa-check text-xs"></i>
                            </div>
                            <p class="text-gray-600">{{ $misiItem }}</p>
                        </li>
                        @endif
                    @endforeach
                </ul>
            </div>

        </div>

        <div class="bg-white p-8 md:p-14 rounded-2xl shadow-sm border border-gray-100 mb-16">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Struktur Organisasi</h2>
                <p class="text-gray-500">Tahun Ajaran 2023/2024</p>
            </div>

            @if($profil->gambar_struktur)
                <div class="flex justify-center">
                    <img src="{{ asset('storage/' . $profil->gambar_struktur) }}" alt="Struktur Organisasi" class="max-w-full md:max-w-4xl mx-auto rounded-xl">
                </div>
            @else
                <div class="flex flex-col items-center overflow-x-auto pb-8">
                    <div class="bg-brand-blue text-white px-10 py-4 rounded-xl shadow-md text-center z-10 w-64">
                        <div class="font-bold text-lg mb-1">Kepala Sekolah</div>
                        <div class="text-sm text-blue-200 font-light">{{ $profil->nama_kepsek ?? 'Budi Santoso, M.Pd' }}</div>
                    </div>

                    <div class="w-px h-8 bg-gray-300"></div>

                    <div class="relative w-full max-w-4xl flex justify-center">
                        <div class="absolute top-0 w-[60%] border-t border-gray-300"></div>
                        <div class="absolute top-0 w-px h-16 bg-gray-300"></div>

                        <div class="w-full flex justify-between px-16 relative">
                            <div class="flex flex-col items-center">
                                <div class="w-px h-6 bg-gray-300"></div>
                                <div class="border border-gray-300 bg-white px-6 py-3 rounded-lg shadow-sm text-gray-700 font-medium text-sm w-40 text-center">
                                    Komite Sekolah
                                </div>
                            </div>
                            
                            <div class="flex flex-col items-center">
                                <div class="w-px h-6 bg-transparent"></div> <div class="border border-gray-300 bg-white px-6 py-3 rounded-lg shadow-sm text-gray-700 font-medium text-sm w-40 text-center z-10 mt-6 relative bg-white">
                                    Tata Usaha
                                </div>
                            </div>

                            <div class="flex flex-col items-center">
                                <div class="w-px h-6 bg-gray-300"></div>
                                <div class="border border-gray-300 bg-white px-6 py-3 rounded-lg shadow-sm text-gray-700 font-medium text-sm w-40 text-center">
                                    Perpustakaan
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="w-px h-10 bg-gray-300"></div>

                    <div class="bg-[#86efac] border-2 border-brand-green p-6 rounded-xl w-full max-w-3xl z-10 shadow-sm text-center">
                        <div class="font-bold text-gray-900 mb-4 text-lg">Dewan Guru</div>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="bg-white rounded-md py-2 px-2 text-sm font-semibold text-gray-700 shadow-sm">Guru Kelas I - VI</div>
                            <div class="bg-white rounded-md py-2 px-2 text-sm font-semibold text-gray-700 shadow-sm">Guru PAI</div>
                            <div class="bg-white rounded-md py-2 px-2 text-sm font-semibold text-gray-700 shadow-sm">Guru PJOK</div>
                            <div class="bg-white rounded-md py-2 px-2 text-sm font-semibold text-gray-700 shadow-sm">Guru Mulok</div>
                        </div>
                    </div>

                    <div class="w-px h-10 bg-gray-300"></div>

                    <div class="bg-gray-200 border border-gray-400 px-16 py-4 rounded-lg shadow-sm text-gray-800 font-bold w-64 text-center">
                        Siswa / Siswi
                    </div>

                </div>
            @endif
        </div>

    </main>

    <footer class="bg-[#1A202C] text-gray-300 py-16 text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p>© 2024 SD N 2 Parikesit. Unggul dalam Prestasi, Santun dalam Budi Pekerti.</p>
        </div>
    </footer>

</body>
</html>