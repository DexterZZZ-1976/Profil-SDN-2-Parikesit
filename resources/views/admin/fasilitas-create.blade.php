<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Fasilitas Baru - Admin Panel</title>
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
            <h2 class="text-xl font-bold text-brand-blue">Tambah Fasilitas Baru</h2>
            <div class="flex items-center gap-3 cursor-pointer">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-900 leading-tight">Admin Utama</p>
                </div>
                <img src="https://ui-avatars.com/api/?name=Admin+Utama" class="w-9 h-9 rounded-full border border-gray-200">
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            <form action="{{ url('/admin/fasilitas-edit') }}" method="POST" enctype="multipart/form-data" class="max-w-4xl mx-auto pb-10">
                @csrf

                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-brand-blue mb-1">Tambah Sarana Baru</h2>
                    <p class="text-gray-600 text-sm">Isi formulir di bawah ini untuk menambahkan sarana atau fasilitas baru ke dalam sistem web sekolah.</p>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8">
                    <div class="flex items-center gap-3 mb-8 pb-4 border-b border-gray-100">
                        <i class="fa-solid fa-circle-plus text-brand-blue text-xl"></i>
                        <h3 class="text-lg font-bold text-brand-blue">Formulir Pendaftaran Fasilitas</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                        <div class="md:col-span-4 flex flex-col items-center">
                            <label class="block text-sm font-semibold text-gray-900 mb-3 w-full text-center">Foto Fasilitas <span class="text-red-500">*</span></label>
                            
                            <label class="w-full h-48 border-2 border-dashed @error('foto_fasilitas') border-red-500 bg-red-50 @else border-gray-300 bg-gray-50/50 @enderror hover:bg-gray-50 transition rounded-xl flex flex-col items-center justify-center p-4 cursor-pointer text-center group">
                                <div class="w-10 h-10 bg-blue-50 text-brand-blue rounded-full flex items-center justify-center text-md mb-2 group-hover:scale-110 transition"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                <p class="font-bold text-gray-800 text-xs mb-0.5">Pilih Berkas Gambar</p>
                                <p class="text-[10px] text-gray-500">JPG/PNG (Maks. 2MB)</p>
                                <input type="file" name="foto_fasilitas" accept="image/*" class="hidden" required>
                            </label>
                            @error('foto_fasilitas') <p class="text-red-500 text-xs mt-2 text-center">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-8 space-y-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Nama Fasilitas <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_fasilitas" value="{{ old('nama_fasilitas') }}" class="w-full border @error('nama_fasilitas') border-red-500 @else border-gray-300 @enderror rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-blue" required>
                                @error('nama_fasilitas') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Deskripsi Detail <span class="text-red-500">*</span></label>
                                <textarea name="deskripsi_fasilitas" rows="5" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-brand-blue resize-none" required>{{ old('deskripsi_fasilitas') }}</textarea>
                                @error('deskripsi_fasilitas') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 mt-8 pt-6 flex justify-end gap-4">
                        <a href="{{ url('/admin/fasilitas-edit') }}" class="border border-gray-800 text-gray-900 font-semibold px-8 py-2.5 rounded-lg hover:bg-gray-50 text-sm transition">Batal</a>
                        <button type="submit" class="bg-brand-blue text-white font-semibold px-8 py-2.5 rounded-lg hover:bg-[#07182b] text-sm transition flex items-center gap-2"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
                    </div>
                </div>
            </form>
        </main>
    </div>
</body>
</html>