<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Guru Baru - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-blue': '#0A2540',
                        'brand-green': '#16A34A',
                        'bg-admin': '#F8FAFC',
                        'sidebar-active': '#7EF593'
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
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
            <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-border-all w-5"></i> Dashboard
            </a>
            <a href="/admin/beranda" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-window-maximize w-5"></i> Konten Beranda
            </a>
            <a href="/admin/profil" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
                <i class="fa-solid fa-school w-5"></i> Profil Sekolah
            </a>
            <a href="/admin/guru" class="flex items-center gap-3 px-4 py-3 bg-sidebar-active text-gray-900 rounded-lg transition font-semibold shadow-sm">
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
            <h2 class="text-xl font-bold text-brand-blue">Tambah Guru</h2>
            <img src="https://ui-avatars.com/api/?name=Admin+Utama" class="w-9 h-9 rounded-full border border-gray-200">
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            <form action="{{ route('guru.store') }}" method="POST" enctype="multipart/form-data" class="max-w-4xl mx-auto pb-10">
                @csrf
                
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-brand-blue mb-2">Tambah Data Guru Baru</h2>
                    <p class="text-gray-600 text-sm">Masukkan informasi, kontak, profil, dan tugas mengajar tenaga pengajar baru.</p>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-8 md:p-10 mb-6">
                    
                    <div class="flex flex-col sm:flex-row items-center gap-6 mb-10 border-b border-gray-100 pb-8">
                        <div class="w-24 h-24 rounded-full overflow-hidden border border-gray-300 flex items-center justify-center bg-gray-50">
                            <i class="fa-regular fa-user text-4xl text-gray-400"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-gray-900 mb-1">Foto Profil</h3>
                            <label class="inline-block border border-gray-300 text-gray-700 font-semibold px-4 py-2 rounded-lg hover:bg-gray-50 transition text-sm cursor-pointer">
                                Pilih Foto
                                <input type="file" name="foto" accept="image/*" class="hidden">
                            </label>
                            <p class="text-[11px] text-gray-500 mt-2">Format: JPG, PNG (Maks 2MB).</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Nama Lengkap & Gelar <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" required placeholder="Contoh: Budi Santoso, S.Pd" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">NIP (Nomor Induk Pegawai)</label>
                            <input type="text" name="nip" placeholder="Masukkan NIP" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Email Dinas</label>
                            <input type="email" name="email" placeholder="Contoh: guru@sdn2parikesit.sch.id" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Jabatan Struktural</label>
                            <input type="text" name="jabatan" placeholder="Contoh: Wali Kelas 5A" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Pendidikan Terakhir</label>
                            <input type="text" name="pendidikan" placeholder="Contoh: S1 PGSD" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Mata Pelajaran Utama</label>
                            <input type="text" name="mapel" placeholder="Contoh: Tematik, Matematika" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Nomor WhatsApp</label>
                            <input type="text" name="whatsapp" placeholder="Contoh: 081234567890" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-8 md:p-10 mb-8">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <i class="fa-solid fa-list-check text-brand-blue text-xl"></i>
                        <h3 class="text-lg font-bold text-brand-blue">Tugas Akademik (Opsional)</h3>
                    </div>

                    <div class="space-y-4 mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 bg-gray-50 border border-gray-200 rounded-xl p-4 items-center">
                            <div class="md:col-span-3">
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kelas</label>
                                <input type="text" name="tugas_kelas[]" placeholder="Contoh: Kelas 5A" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                            </div>
                            <div class="md:col-span-5">
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tugas / Peran</label>
                                <input type="text" name="tugas_peran[]" placeholder="Contoh: Wali Kelas" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                            </div>
                            <div class="md:col-span-3">
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tahun Ajaran</label>
                                <input type="text" name="tugas_ta[]" placeholder="Contoh: 2023/2024" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white">
                            </div>
                        </div>
                    </div>

                    <p class="text-xs text-gray-500 text-center italic mt-2">Biarkan kosong jika belum ada penugasan akademik.</p>
                </div>

                <div class="flex justify-end gap-4">
                    <a href="/admin/guru" class="border border-gray-800 text-gray-900 font-semibold px-8 py-2.5 rounded-lg hover:bg-gray-50 text-sm transition">Batal</a>
                    <button type="submit" class="bg-brand-green text-white font-semibold px-8 py-2.5 rounded-lg hover:bg-green-700 shadow-sm text-sm transition">Simpan Data Baru</button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>