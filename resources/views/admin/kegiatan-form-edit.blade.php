<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kegiatan - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: { colors: { 'brand-blue': '#0A2540', 'brand-green': '#007A33', 'bg-admin': '#F8FAFC', 'sidebar-active': '#7EF593' } }
            }
        }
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
            <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 bg-sidebar-active text-gray-900 rounded-lg transition font-semibold shadow-sm">
                <i class="fa-solid fa-border-all w-5"></i> Dashboard
            </a>
            <a href="/admin/beranda" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-window-maximize w-5"></i> Konten Beranda
            </a>
            <a href="/admin/profil" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-school w-5"></i> Profil Sekolah
            </a>
            <a href="/admin/guru" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-chalkboard-user w-5"></i> Guru
            </a>
            <a href="/admin/siswa" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-users w-5"></i> Siswa
            </a>
            <a href="/admin/fasilitas" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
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
        </div>

        <div class="p-4 border-t border-gray-200">
            <a href="/admin/pengaturan" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-gear w-5"></i> Pengaturan
            </a>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-8 flex-shrink-0 z-10">
            <h2 class="text-xl font-bold text-brand-blue">Edit Kegiatan</h2>
            <img src="https://ui-avatars.com/api/?name=Admin+Utama" class="w-9 h-9 rounded-full border border-gray-200">
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            <div class="max-w-3xl mx-auto pb-10">
                <div class="mb-6">
                    <a href="/admin/kegiatan" class="text-sm text-gray-500 hover:text-brand-green flex items-center gap-2 mb-2">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Kegiatan
                    </a>
                    <h2 class="text-2xl font-bold text-brand-blue">Form Edit Dokumentasi Kegiatan</h2>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <form action="/admin/kegiatan/{{ $kegiatan->id }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Kegiatan / Acara</label>
                            <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-brand-green focus:ring-1 focus:ring-brand-green">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi Singkat Kegiatan</label>
                            <textarea name="deskripsi" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-brand-green focus:ring-1 focus:ring-brand-green">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Foto Saat Ini</label>
                            <div class="w-40 h-28 bg-gray-100 border rounded-lg overflow-hidden mb-3">
                                <img src="{{ asset('storage/' . $kegiatan->foto) }}" class="w-full h-full object-cover">
                            </div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Ganti Foto Baru *(Kosongkan jika tidak ingin mengubah)</label>
                            <input type="file" name="foto" class="w-full text-sm text-gray-500 border border-gray-300 rounded-lg p-1 focus:outline-none">
                        </div>

                        <div class="flex justify-end gap-3 pt-4 border-t">
                            <a href="/admin/kegiatan" class="px-4 py-2 border rounded-lg text-gray-700 hover:bg-gray-50 text-sm font-medium">Batal</a>
                            <button type="submit" class="px-5 py-2 bg-brand-green text-white rounded-lg hover:bg-green-800 font-semibold text-sm shadow-sm">Perbarui Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>