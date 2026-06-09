<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Fasilitas - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { 'brand-blue': '#0A2540', 'brand-green': '#007A33', 'bg-admin': '#F8FAFC', 'sidebar-active': '#7EF593' } } } }
    </script>
</head>
<body class="bg-bg-admin text-gray-800 font-sans antialiased h-screen overflow-hidden flex">

    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col h-full flex-shrink-0 z-20">
        <div class="h-20 flex items-center px-6 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-brand-blue text-white rounded-lg flex items-center justify-center text-lg">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <h1 class="font-bold text-brand-blue text-lg leading-tight">Admin Panel</h1>
                    <p class="text-xs text-gray-500">SD N 2 Parikesit</p>
                </div>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
            <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium"><i class="fa-solid fa-border-all w-5"></i> Dashboard</a>
            <a href="/admin/beranda-edit" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium"><i class="fa-solid fa-window-maximize w-5"></i> Konten Beranda</a>
            <a href="/admin/profil-edit" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium"><i class="fa-solid fa-school w-5"></i> Profil Sekolah</a>
            <a href="/admin/guru" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium"><i class="fa-solid fa-chalkboard-user w-5"></i> Guru</a>
            <a href="/admin/siswa" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium"><i class="fa-solid fa-users w-5"></i> Siswa</a>
            <a href="/admin/fasilitas-edit" class="flex items-center gap-3 px-4 py-3 bg-sidebar-active text-gray-900 rounded-lg transition font-semibold shadow-sm"><i class="fa-solid fa-building w-5"></i> Fasilitas</a>
            <a href="/admin/galeri" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium"><i class="fa-regular fa-image w-5"></i> Galeri Utama</a>
            <a href="/admin/prestasi" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium"><i class="fa-solid fa-trophy w-5"></i> Data Prestasi</a>
            <a href="/admin/kegiatan" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium"><i class="fa-solid fa-camera-retro w-5"></i> Data Kegiatan</a>
            <a href="/admin/pesan" class="flex items-center justify-between px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium"><div class="flex items-center gap-3"><i class="fa-regular fa-envelope w-5"></i> Pesan Masuk</div><span class="bg-[#007A33] text-white text-[10px] font-bold px-2 py-0.5 rounded-full">3</span></a>
            <a href="/admin/kontak" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium"><i class="fa-solid fa-address-book w-5"></i> Info Kontak</a>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-full overflow-hidden">
        
        <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-8 flex-shrink-0 z-10">
            <h2 class="text-xl font-bold text-brand-blue">Kelola Halaman Fasilitas</h2>
            <div class="flex items-center gap-3 cursor-pointer">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-900 leading-tight">Admin Utama</p>
                </div>
                <img src="https://ui-avatars.com/api/?name=Admin+Utama" alt="Admin" class="w-9 h-9 rounded-full border border-gray-200">
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            <div class="max-w-6xl mx-auto pb-10">
                
                @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
                @endif

                <form action="{{ url('/admin/fasilitas/update-header') }}" method="POST" class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8 mb-8">
                    @csrf @method('PUT')
                    
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-heading text-brand-blue text-xl"></i>
                            <h3 class="text-lg font-bold text-brand-blue">Teks Pembuka Halaman</h3>
                        </div>
                        <button type="submit" class="bg-[#007A33] text-white font-semibold px-5 py-2 rounded-lg hover:bg-green-800 transition flex items-center gap-2 shadow-sm text-sm">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan Teks
                        </button>
                    </div>
                    
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Judul Halaman</label>
                            <input type="text" name="judul_halaman" value="{{ $header->judul_halaman ?? 'Fasilitas Sekolah' }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Deskripsi Singkat</label>
                            <textarea name="deskripsi_halaman" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm text-gray-700 focus:ring-2 focus:ring-brand-blue outline-none resize-none">{{ $header->deskripsi_halaman ?? 'Kami menyediakan lingkungan belajar yang bersih, aman, dan nyaman untuk mendukung perkembangan optimal setiap siswa di SD N 2 Parikesit.' }}</textarea>
                        </div>
                    </div>
                </form>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col">
                    <div class="p-6 border-b border-gray-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-gray-50/50">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-building text-brand-blue text-xl"></i>
                            <h3 class="text-xl font-bold text-brand-blue">Daftar Item Fasilitas</h3>
                        </div>
                        <a href="{{ url('/admin/fasilitas/create') }}" class="bg-brand-blue text-white font-semibold px-4 py-2 rounded-lg hover:bg-[#07182b] transition flex items-center gap-2 shadow-sm text-sm">
                            <i class="fa-solid fa-plus"></i> Tambah Fasilitas Baru
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 bg-white">
                                    <th class="py-4 px-6 text-xs font-bold text-gray-500 uppercase text-center w-28">Foto</th>
                                    <th class="py-4 px-6 text-xs font-bold text-gray-500 uppercase">Nama Fasilitas</th>
                                    <th class="py-4 px-6 text-xs font-bold text-gray-500 uppercase">Deskripsi</th>
                                    <th class="py-4 px-6 text-xs font-bold text-gray-500 uppercase text-center w-24">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm">
                                @forelse($fasilitas as $item)
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                    <td class="py-3 px-6 text-center">
                                        <form action="{{ url('/admin/fasilitas/' . $item->id . '/update-foto') }}" method="POST" enctype="multipart/form-data" class="w-16 h-16 rounded-lg overflow-hidden mx-auto border border-gray-300 relative group shadow-sm bg-gray-100">
                                            @csrf @method('PUT')
                                            <img src="{{ asset('storage/' . $item->foto_fasilitas) }}" class="w-full h-full object-cover">
                                            <label class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-200 flex flex-col items-center justify-center text-white cursor-pointer gap-0.5">
                                                <i class="fa-solid fa-camera text-xs"></i>
                                                <span class="text-[9px] font-bold tracking-wider uppercase">Ganti</span>
                                                <input type="file" name="foto_fasilitas" onchange="this.form.submit()" class="hidden" accept="image/*">
                                            </label>
                                        </form>
                                    </td>
                                    <td class="py-4 px-6 font-bold text-gray-900">{{ $item->nama_fasilitas }}</td>
                                    <td class="py-4 px-6 text-gray-600 truncate max-w-xs">{{ Str::limit($item->deskripsi_fasilitas, 50) }}</td>
                                    <td class="py-4 px-6 text-center">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ url('/admin/fasilitas/' . $item->id . '/edit') }}" class="w-8 h-8 rounded-lg border border-gray-300 text-gray-600 hover:text-brand-blue hover:bg-blue-50 transition flex items-center justify-center">
                                                <i class="fa-solid fa-pen text-xs"></i>
                                            </a>
                                            <form action="{{ url('/admin/fasilitas/' . $item->id) }}" method="POST" onsubmit="return confirm('Hapus fasilitas ini?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="w-8 h-8 rounded-lg border border-red-200 text-red-500 hover:bg-red-50 transition flex items-center justify-center">
                                                    <i class="fa-regular fa-trash-can text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-gray-500">Data belum tersedia.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>
</body>
</html>