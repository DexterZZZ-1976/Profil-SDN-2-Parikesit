<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Fasilitas - Admin Panel</title>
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
            <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-border-all w-5"></i> Dashboard
            </a>
            <a href="/admin/beranda-edit" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-window-maximize w-5"></i> Konten Beranda
            </a>
            <a href="/admin/profil-edit" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-school w-5"></i> Profil Sekolah
            </a>
            <a href="/admin/guru" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-chalkboard-user w-5"></i> Guru
            </a>
            <a href="/admin/siswa" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-users w-5"></i> Siswa
            </a>
            <a href="/admin/fasilitas-edit" class="flex items-center gap-3 px-4 py-3 bg-sidebar-active text-gray-900 rounded-lg transition font-semibold shadow-sm">
                <i class="fa-solid fa-building w-5"></i> Fasilitas
            </a>
            <a href="/admin/galeri" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-regular fa-image w-5"></i> Galeri Utama
            </a>
            <a href="/admin/prestasi" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-trophy w-5"></i> Data Prestasi
            </a>
            <a href="/admin/kegiatan" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-camera-retro w-5"></i> Data Kegiatan
            </a>
            <a href="/admin/pesan" class="flex items-center justify-between px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <div class="flex items-center gap-3">
                    <i class="fa-regular fa-envelope w-5"></i> Pesan Masuk
                </div>
                <span class="bg-[#007A33] text-white text-[10px] font-bold px-2 py-0.5 rounded-full">3</span>
            </a>
            <a href="/admin/kontak" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-address-book w-5"></i> Info Kontak
            </a>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-full overflow-hidden">
        
        <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-8 flex-shrink-0 z-10">
            <h2 class="text-xl font-bold text-brand-blue">Edit Data Fasilitas</h2>
            <div class="flex items-center gap-3 cursor-pointer">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-900 leading-tight">Admin Utama</p>
                </div>
                <img src="https://ui-avatars.com/api/?name=Admin+Utama" class="w-9 h-9 rounded-full border border-gray-200">
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            <form action="{{ url('/admin/fasilitas/' . $fasilitas->id) }}" method="POST" enctype="multipart/form-data" class="max-w-4xl mx-auto pb-10">
                @csrf @method('PUT')

                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-brand-blue mb-1">Perbarui Item Fasilitas</h2>
                    <p class="text-gray-600 text-sm">Ubah detail nama fasilitas dan deskripsi yang akan ditampilkan di halaman depan.</p>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8">
                    <div class="flex items-center gap-3 mb-8 pb-4 border-b border-gray-100">
                        <i class="fa-solid fa-pen-to-square text-brand-blue text-xl"></i>
                        <h3 class="text-lg font-bold text-brand-blue">Informasi Lengkap Fasilitas</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                        <div class="md:col-span-4 flex flex-col items-center">
                            <div class="w-full h-48 rounded-xl border border-gray-300 overflow-hidden bg-gray-100 shadow-inner mb-4 relative">
                                <img src="{{ asset('storage/' . $fasilitas->foto_fasilitas) }}" class="w-full h-full object-cover">
                                <div class="absolute top-2 right-2 bg-black/60 text-white text-[10px] px-2 py-1 rounded">Foto Saat Ini</div>
                            </div>
                            <label class="w-full bg-blue-50 text-brand-blue border border-brand-blue py-2 rounded-lg text-sm font-semibold cursor-pointer hover:bg-blue-100 text-center flex items-center justify-center gap-2">
                                <i class="fa-solid fa-image"></i> Ganti Foto Fasilitas
                                <input type="file" name="foto_fasilitas" accept="image/*" class="hidden">
                            </label>
                        </div>

                        <div class="md:col-span-8 space-y-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Nama Fasilitas <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_fasilitas" value="{{ old('nama_fasilitas', $fasilitas->nama_fasilitas) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-blue" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Deskripsi Detail <span class="text-red-500">*</span></label>
                                <textarea name="deskripsi_fasilitas" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-brand-blue resize-none" required>{{ old('deskripsi_fasilitas', $fasilitas->deskripsi_fasilitas) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 mt-8 pt-6 flex justify-end gap-4">
                        <a href="{{ url('/admin/fasilitas-edit') }}" class="border border-gray-800 text-gray-900 font-semibold px-8 py-2.5 rounded-lg hover:bg-gray-50 text-sm transition">Batal</a>
                        <button type="submit" class="bg-[#007A33] text-white font-semibold px-8 py-2.5 rounded-lg hover:bg-green-800 text-sm transition flex items-center gap-2"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </main>
    </div>
</body>
</html>