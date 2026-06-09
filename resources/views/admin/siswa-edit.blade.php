<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa - Admin Panel</title>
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
            <a href="/admin/siswa" class="flex items-center gap-3 px-4 py-3 bg-sidebar-active text-gray-900 rounded-lg transition font-semibold shadow-sm">
                <i class="fa-solid fa-users w-5"></i> Siswa
            </a>
            <a href="/admin/fasilitas-edit" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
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

        <div class="p-4 border-t border-gray-200">
            <a href="/admin/pengaturan" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-gear w-5"></i> Pengaturan
            </a>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-8 flex-shrink-0">
            <h2 class="text-xl font-bold text-brand-blue">Edit Data Siswa</h2>
            <div class="flex items-center gap-3">
                <img src="https://ui-avatars.com/api/?name=Admin+Utama" class="w-9 h-9 rounded-full border border-gray-200">
                <span class="text-sm font-semibold text-gray-700">Admin Utama</span>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl border border-gray-200 shadow-sm">
                <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="space-y-6">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div><label class="block text-sm font-semibold mb-2">Nama Lengkap *</label><input type="text" name="nama" value="{{ old('nama', $siswa->nama) }}" class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-blue outline-none" required></div>
                            <div><label class="block text-sm font-semibold mb-2">NISN *</label><input type="text" name="nisn" value="{{ old('nisn', $siswa->nisn) }}" class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-blue outline-none" required></div>
                            <div><label class="block text-sm font-semibold mb-2">Tempat Lahir *</label><input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}" class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-blue outline-none" required></div>
                            <div><label class="block text-sm font-semibold mb-2">Tanggal Lahir *</label><input type="date" name="tgl_lahir" value="{{ old('tgl_lahir', $siswa->tgl_lahir) }}" class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-blue outline-none" required></div>
                            <div>
                                <label class="block text-sm font-semibold mb-2">Agama *</label>
                                <select name="agama" class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-blue outline-none" required>
                                    <option value="Islam" {{ $siswa->agama == 'Islam' ? 'selected' : '' }}>Islam</option>
                                    <option value="Kristen" {{ $siswa->agama == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                    <option value="Katolik" {{ $siswa->agama == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                    <option value="Hindu" {{ $siswa->agama == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                    <option value="Buddha" {{ $siswa->agama == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                    <option value="Konghucu" {{ $siswa->agama == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold mb-2">Jenis Kelamin *</label>
                                <select name="jk" class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-blue outline-none" required>
                                    <option value="Laki-laki" {{ $siswa->jk == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ $siswa->jk == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div><label class="block text-sm font-semibold mb-2">Kelas *</label><input type="text" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-blue outline-none" required></div>
                            <div><label class="block text-sm font-semibold mb-2">Tahun Masuk *</label><input type="text" name="tahun_masuk" value="{{ old('tahun_masuk', $siswa->tahun_masuk) }}" class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-blue outline-none" required></div>
                            <div>
                                <label class="block text-sm font-semibold mb-2">Status Siswa</label>
                                <select name="status" class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-blue outline-none">
                                    <option value="Aktif" {{ $siswa->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Pindah" {{ $siswa->status == 'Pindah' ? 'selected' : '' }}>Pindah</option>
                                    <option value="Lulus" {{ $siswa->status == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                    <option value="Cuti" {{ $siswa->status == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4"><label class="block text-sm font-semibold mb-2">Alamat Lengkap *</label><textarea name="alamat" rows="3" class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-blue outline-none" required>{{ old('alamat', $siswa->alamat) }}</textarea></div>

                    <div class="border-t pt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div><label class="block text-sm font-semibold mb-2">Nama Ayah</label><input type="text" name="nama_ayah" value="{{ old('nama_ayah', $siswa->nama_ayah) }}" class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-blue outline-none"></div>
                        <div><label class="block text-sm font-semibold mb-2">Nama Ibu</label><input type="text" name="nama_ibu" value="{{ old('nama_ibu', $siswa->nama_ibu) }}" class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-blue outline-none"></div>
                        <div><label class="block text-sm font-semibold mb-2">No. HP Ortu</label><input type="text" name="kontak_ortu" value="{{ old('kontak_ortu', $siswa->kontak_ortu) }}" class="w-full border rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-blue outline-none"></div>
                    </div>

                    <div class="flex justify-end gap-3 pt-6 border-t">
                        <a href="{{ route('siswa.index') }}" class="px-5 py-2.5 text-gray-600 font-semibold hover:text-gray-800 transition">Batal</a>
                        <button type="submit" class="bg-brand-blue text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-blue-900 transition">Update Data</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>