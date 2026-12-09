<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Institut Hijau Indonesia</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        eco: {
                            50: '#f4f7f4',
                            100: '#e6ede6',
                            200: '#ccdccd',
                            600: '#4a7c59',
                            700: '#3b6347',
                            800: '#2b4c36',
                            900: '#1b3022',
                        },
                        nature: '#faf9f5'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-nature font-sans antialiased min-h-screen flex items-center justify-center p-0 sm:p-4">

    <!-- Kontainer Utama Berbasis Split-Screen Grid -->
    <div class="bg-white w-full max-w-6xl min-h-screen sm:min-h-[85vh] grid md:grid-cols-12 shadow-[0_10px_50px_rgba(0,0,0,0.04)] sm:rounded-3xl overflow-hidden border border-eco-100/50">

        <!-- ================= SISI KIRI: ILUSTRASI & GAMBAR STUDI (Hidden on Mobile) ================= -->
        <div class="hidden md:flex md:col-span-6 lg:col-span-7 bg-gradient-to-br from-eco-800 to-eco-900 p-12 flex-col justify-between relative overflow-hidden text-white">

            <!-- Elemen Ilustrasi Abstrak Organik (Background Accent) -->
            <div class="absolute -top-10 -left-10 w-64 h-64 bg-eco-600/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-eco-700/10 rounded-full blur-2xl pointer-events-none"></div>

            <!-- Header Kecil -->
            <div class="z-10 flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-xs font-semibold tracking-wider uppercase text-eco-200/80">LMS Learning Ecosystem</span>
            </div>

            <!-- Bagian Tengah: Gambar Studi & Frame Estetik -->
            <div class="my-auto z-10 space-y-8">
                <!-- Frame Gambar Studi yang Unik dengan Sudut Melengkung Organik -->
                <div class="relative inline-block w-full max-w-md mx-auto group">
                    <div class="absolute inset-0 bg-eco-600 rounded-[2rem] rotate-3 scale-102 opacity-20 group-hover:rotate-1 transition-transform duration-500"></div>

                    <!-- Gambar Studi/Edukasi Bertema Alam -->
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80"
                         alt="Studi Lingkungan Hijau"
                         class="w-full h-64 object-cover rounded-[2rem] shadow-xl border-4 border-eco-700/50 transform -rotate-2 group-hover:rotate-0 transition-transform duration-500">

                    <!-- Badge Ilustrasi Kecil di Atas Gambar -->
                    <div class="absolute -bottom-4 -right-4 bg-white text-eco-900 px-4 py-2 rounded-2xl shadow-lg flex items-center gap-2 border border-eco-100 transform rotate-3">
                        <span class="text-xl">🌿</span>
                        <div class="text-left">
                            <p class="text-[10px] font-bold text-eco-600 uppercase tracking-tight">Eco-Education</p>
                            <p class="text-xs font-extrabold">Active Platform</p>
                        </div>
                    </div>
                </div>

                <!-- Teks Motivasi / Headline -->
                <div class="space-y-3 max-w-md">
                    <h3 class="text-3xl font-bold tracking-tight leading-tight">
                        Membentuk Generasi <span class="text-emerald-400">Penyelamat Bumi</span> Melalui Edukasi.
                    </h3>
                    <p class="text-sm text-eco-100/80 leading-relaxed">
                        Kelola kurikulum, pantau progres peserta, dan formulasikan materi edukasi lingkungan terbaik langsung dari pusat kendali administrasi Anda.
                    </p>
                </div>
            </div>

            <!-- Footer Sisi Kiri -->
            <div class="z-10 text-xs text-eco-200/60 flex justify-between items-center border-t border-eco-700/40 pt-4">
                <span>Institut Hijau Indonesia</span>
                <span>v2.4.0</span>
            </div>
        </div>

        <!-- ================= SISI KANAN: FORM LOGIN ADMIN (Responsive) ================= -->
        <div class="col-span-12 md:col-span-6 lg:col-span-5 flex flex-col justify-center py-12 px-6 sm:px-12 md:px-8 lg:px-12 bg-white relative">

            <!-- Logo Tanpa Container (Menyatu Bersih dengan Background) -->
            <div class="mb-8 text-center md:text-left">
                <img src="https://program.instituthijauindonesia.or.id/images/logo.webp"
                     alt="Logo Institut Hijau Indonesia"
                     class="h-16 w-auto object-contain mx-auto md:mx-0 transition-transform hover:scale-105 duration-300">
            </div>

            <!-- Judul Form -->
            <div class="text-center md:text-left mb-8">
                <h2 class="text-2xl font-black text-eco-900 tracking-tight">
                    Admin <span class="text-eco-600 font-semibold">Portal</span>
                </h2>
                <p class="mt-2 text-sm text-eco-700/70">
                    Silakan masuk menggunakan kredensial admin Anda.
                </p>
            </div>

            <!-- Alert Session State (Error / Success) -->
            @if(session('error'))
                <div class="mb-5 bg-red-50 border-l-4 border-red-500 p-4 rounded-xl">
                    <div class="flex">
                        <svg class="h-5 w-5 text-red-500 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                        <p class="ml-3 text-sm font-medium text-red-800">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-5 bg-eco-50 border-l-4 border-eco-600 p-4 rounded-xl">
                    <p class="text-sm font-medium text-eco-800">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Form Autentikasi -->
            <form class="space-y-5" action="{{ route('admin.login.process') }}" method="POST">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-eco-800 uppercase tracking-wider mb-2 ml-1">
                        Alamat Email
                    </label>
                    <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                        placeholder="admin@instituthijau.or.id"
                        class="block w-full px-4 py-3.5 bg-eco-50/40 border border-eco-200 rounded-2xl text-eco-900 placeholder-eco-700/30 focus:outline-none focus:ring-2 focus:ring-eco-600 focus:border-transparent focus:bg-white text-sm transition-all duration-200">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-eco-800 uppercase tracking-wider mb-2 ml-1">
                        Password
                    </label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        placeholder="••••••••"
                        class="block w-full px-4 py-3.5 bg-eco-50/40 border border-eco-200 rounded-2xl text-eco-900 placeholder-eco-700/30 focus:outline-none focus:ring-2 focus:ring-eco-600 focus:border-transparent focus:bg-white text-sm transition-all duration-200">
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-2xl shadow-md text-sm font-bold text-white bg-eco-600 hover:bg-eco-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-eco-600 transform active:scale-[0.99] transition-all duration-200">
                        Masuk ke Dashboard
                    </button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative mb-5">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-eco-100"></div>
                    </div>
                    <div class="relative flex justify-center text-xs">
                        <span class="bg-white px-4 font-semibold text-eco-700/60">Atau masuk dengan SSO Portal IHI</span>
                    </div>
                </div>

                <a href="{{ route('login.google') }}"
                   class="w-full flex items-center justify-center gap-3 py-3.5 px-4 border border-eco-200 rounded-2xl bg-white hover:bg-eco-50/60 hover:border-eco-600/40 text-sm font-bold text-eco-900 shadow-sm hover:shadow transition-all duration-200">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.44a5.51 5.51 0 0 1-2.39 3.61v3h3.87c2.26-2.08 3.57-5.15 3.57-8.64z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.87-3c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.95H1.29v3.1A12 12 0 0 0 12 24z"/>
                        <path fill="#FBBC05" d="M5.28 14.29A7.2 7.2 0 0 1 4.9 12c0-.79.14-1.56.38-2.29V6.61H1.29A12 12 0 0 0 0 12c0 1.94.46 3.77 1.29 5.39l3.99-3.1z"/>
                        <path fill="#EA4335" d="M12 4.76c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.29 6.61l3.99 3.1C6.23 6.87 8.88 4.76 12 4.76z"/>
                    </svg>
                    <span>Masuk Admin dengan Google</span>
                </a>
            </div>

            <!-- Footer Tautan Kembali -->
            <div class="mt-8 pt-6 border-t border-eco-100 text-center md:text-left text-xs text-eco-700/60">
                Bukan admin? <a href="{{ route('login') }}" class="font-bold text-eco-600 hover:text-eco-800 hover:underline transition-colors ml-1">Kembali ke Portal Peserta</a>
            </div>

            <!-- Hak Cipta Mobile View (Hanya Muncul di Layar Kecil) -->
            <p class="text-center mt-8 text-xs text-eco-700/40 md:hidden">
                &copy; 2026 Institut Hijau Indonesia.
            </p>
        </div>

    </div>

</body>
</html>
