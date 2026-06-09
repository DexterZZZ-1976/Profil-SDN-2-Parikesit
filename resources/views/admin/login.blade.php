<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SD N 2 Parikesit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-blue': '#0A2540',
                        'bg-soft': '#E5E7EB',
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { background: radial-gradient(circle, #f3f4f6 0%, #e5e7eb 100%); }
    </style>
</head>
<body class="font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-8 md:p-10 border border-gray-100">
        
        <div class="flex flex-col items-center mb-8">
            <div class="w-16 h-16 bg-brand-blue text-white rounded-full flex items-center justify-center text-2xl mb-4 shadow-sm">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <h1 class="text-2xl font-bold text-brand-blue mb-1 tracking-tight">Admin Panel</h1>
            <p class="text-gray-500 text-sm">SD N 2 Parikesit</p>
        </div>

        @error('email')
            <div class="bg-red-50 border border-red-200 text-red-600 text-sm px-4 py-3 rounded-lg mb-6 flex items-start gap-2">
                <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                <span>{{ $message }}</span>
            </div>
        @enderror

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf
            
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fa-regular fa-envelope text-gray-400"></i>
                </div>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Alamat Email" required
                    class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-lg text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition bg-white">
            </div>

            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-lock text-gray-400"></i>
                </div>
                <input type="password" name="password" placeholder="Password" required
                    class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-lg text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition bg-white">
            </div>

            <div class="flex items-center justify-between mt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 text-brand-blue border-gray-300 rounded focus:ring-brand-blue">
                    <span class="text-sm text-gray-600">Ingat saya</span>
                </label>
                <a href="#" class="text-sm text-gray-800 font-semibold hover:text-brand-blue transition">Lupa Password?</a>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-brand-blue text-white font-semibold py-3.5 rounded-lg hover:bg-[#07182b] transition duration-200 flex items-center justify-center gap-3 shadow-md">
                    Login <i class="fa-solid fa-arrow-right-to-bracket"></i>
                </button>
            </div>
        </form>

        <div class="mt-8 text-center">
            <p class="text-xs text-gray-400 flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-shield-halved"></i> Sistem Informasi Akademik Aman
            </p>
        </div>

    </div>

</body>
</html>