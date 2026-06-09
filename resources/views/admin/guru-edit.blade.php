<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Guru - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-blue': '#0A2540',
                        'brand-green': '#007A33',
                        'bg-admin': '#F8FAFC',
                        'sidebar-active': '#7EF593'
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'sans-serif'],
                    }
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
            <a href="/admin/beranda-edit" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg transition font-medium">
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
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-8 flex-shrink-0 z-10">
            <h2 class="text-xl font-bold text-brand-blue">Edit Guru</h2>
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3 cursor-pointer">
                    <img src="https://ui-avatars.com/api/?name=Admin+Utama&background=E5E7EB&color=4B5563" alt="Admin" class="w-9 h-9 rounded-full border border-gray-200">
                    <span class="text-sm font-semibold text-gray-700">Admin Utama</span>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-8">
            <form action="{{ route('guru.update', $guru->id) }}" method="POST" enctype="multipart/form-data" class="max-w-4xl mx-auto pb-10">
                @csrf
                @method('PUT')
                
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-brand-blue mb-2">Edit Data Guru</h2>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-8 md:p-10 mb-6">
                    <div class="flex flex-col sm:flex-row items-center gap-6 mb-10 border-b border-gray-100 pb-8">
                        <img src="{{ $guru->foto ? asset('storage/'.$guru->foto) : 'https://ui-avatars.com/api/?name='.urlencode($guru->nama) }}" class="w-24 h-24 rounded-full object-cover border border-gray-200">
                        <label class="inline-block border border-gray-300 text-gray-700 font-semibold px-4 py-2 rounded-lg hover:bg-gray-50 transition text-sm cursor-pointer">
                            Ganti Foto
                            <input type="file" name="foto" accept="image/*" class="hidden">
                        </label>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2"><label class="block text-sm font-semibold mb-2">Nama Lengkap & Gelar</label><input type="text" name="nama" value="{{ old('nama', $guru->nama) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm"></div>
                        <div><label class="block text-sm font-semibold mb-2">NIP</label><input type="text" name="nip" value="{{ old('nip', $guru->nip) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm"></div>
                        <div><label class="block text-sm font-semibold mb-2">Email</label><input type="email" name="email" value="{{ old('email', $guru->email) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm"></div>
                        <div><label class="block text-sm font-semibold mb-2">Jabatan</label><input type="text" name="jabatan" value="{{ old('jabatan', $guru->jabatan) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm"></div>
                        <div><label class="block text-sm font-semibold mb-2">Mapel</label><input type="text" name="mapel" value="{{ old('mapel', $guru->mapel) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm"></div>
                        <div><label class="block text-sm font-semibold mb-2">WhatsApp</label><input type="text" name="whatsapp" value="{{ old('whatsapp', $guru->whatsapp) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm"></div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-8 md:p-10 mb-8">
                    <h3 class="text-lg font-bold text-brand-blue mb-6">Tugas Akademik</h3>
                    <div class="space-y-4 mb-6" id="tugas-container">
                        @forelse($guru->tugas_akademik ?? [] as $tugas)
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 bg-gray-50 border p-4 rounded-xl items-center">
                            <div class="md:col-span-3"><input type="text" name="tugas_kelas[]" value="{{ $tugas['kelas'] }}" class="w-full border rounded-lg px-3 py-2 text-sm"></div>
                            <div class="md:col-span-5"><input type="text" name="tugas_peran[]" value="{{ $tugas['peran'] }}" class="w-full border rounded-lg px-3 py-2 text-sm"></div>
                            <div class="md:col-span-3"><input type="text" name="tugas_ta[]" value="{{ $tugas['ta'] }}" class="w-full border rounded-lg px-3 py-2 text-sm"></div>
                            <button type="button" onclick="this.parentElement.remove()" class="text-red-500"><i class="fa-regular fa-trash-can"></i></button>
                        </div>
                        @empty
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 bg-gray-50 border p-4 rounded-xl items-center">
                            <div class="md:col-span-3"><input type="text" name="tugas_kelas[]" placeholder="Kelas" class="w-full border rounded-lg px-3 py-2 text-sm"></div>
                            <div class="md:col-span-5"><input type="text" name="tugas_peran[]" placeholder="Peran" class="w-full border rounded-lg px-3 py-2 text-sm"></div>
                            <div class="md:col-span-3"><input type="text" name="tugas_ta[]" placeholder="Tahun Ajaran" class="w-full border rounded-lg px-3 py-2 text-sm"></div>
                        </div>
                        @endforelse
                    </div>
                    <button type="button" onclick="tambahTugas()" class="w-full border-2 border-dashed border-gray-300 py-3 rounded-xl hover:bg-gray-50 text-sm font-semibold">
                        <i class="fa-solid fa-plus"></i> Tambah Tugas Akademik Baru
                    </button>
                </div>

                <div class="flex justify-end gap-4">
                    <a href="/admin/guru" class="border px-8 py-2.5 rounded-lg font-semibold text-gray-700">Batal</a>
                    <button type="submit" class="bg-brand-green text-white px-8 py-2.5 rounded-lg font-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </main>
    </div>

    <script>
        function tambahTugas() {
            const div = document.createElement('div');
            div.className = "grid grid-cols-1 md:grid-cols-12 gap-4 bg-gray-50 border p-4 rounded-xl items-center mt-4";
            div.innerHTML = `
                <div class="md:col-span-3"><input type="text" name="tugas_kelas[]" placeholder="Kelas" class="w-full border rounded-lg px-3 py-2 text-sm"></div>
                <div class="md:col-span-5"><input type="text" name="tugas_peran[]" placeholder="Peran" class="w-full border rounded-lg px-3 py-2 text-sm"></div>
                <div class="md:col-span-3"><input type="text" name="tugas_ta[]" placeholder="Tahun Ajaran" class="w-full border rounded-lg px-3 py-2 text-sm"></div>
                <button type="button" onclick="this.parentElement.remove()" class="text-red-500"><i class="fa-regular fa-trash-can"></i></button>
            `;
            document.getElementById('tugas-container').appendChild(div);
        }
    </script>
</body>
</html>