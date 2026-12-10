<!DOCTYPE html>
<html lang="id" class="scroll-smooth h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LMS Super Admin') - Institut Hijau Indonesia</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        nature: '#faf9f5'
                    }
                }
            }
        }
    </script>

    <!-- Mencegah FOUC (Flash of Unstyled Content) Dark Mode -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-nature dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 font-sans antialiased h-full transition-colors duration-300">

    <!-- LAYER UTAMA CONTAINER -->
    <div class="flex h-full overflow-hidden">

        <!-- 1. SIDEBAR: Tetap kokoh di sisi kiri penuh -->
        @include('superadmin.layouts.sidebar')

        <!-- 2. KANAN CONTAINER: Mengatur scroll mandiri agar tidak merusak posisi sidebar -->
        <div class="flex-1 flex flex-col min-w-0 h-full overflow-y-auto">

            <!-- HEADER: Sekarang berada di sini, hanya selebar sisa layar kanan -->
            @include('superadmin.layouts.header')

            <!-- KONTEN UTAMA: Diberikan min-h-screen bayangan agar footer terdorong ke bawah secara alami -->
            <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10">
                <div class="opacity-100 transition-opacity duration-300">
                    @yield('content')
                </div>
            </main>

            <!-- FOOTER: Berada tepat di bawah konten utama -->
            @include('superadmin.layouts.footer')

        </div>
    </div>

    <!-- FLOATING THEME SWITCHER -->
    <div class="fixed bottom-24 md:bottom-6 right-6 z-50">
        <button onclick="toggleTheme()"
                id="theme-toggle-btn"
                class="p-3.5 bg-white dark:bg-zinc-900 text-amber-500 dark:text-amber-400 rounded-full shadow-[0_4px_20px_rgba(0,0,0,0.1)] dark:shadow-[0_4px_20px_rgba(0,0,0,0.4)] border border-amber-100 dark:border-zinc-800 focus:outline-none hover:scale-110 active:scale-95 transition-all duration-200"
                aria-label="Ubah Tema">
            <svg id="sun-icon" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707m2.828 9.9a5 5 0 117.072 0l-7.072 0z" />
            </svg>
            <svg id="moon-icon" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
        </button>
    </div>

    <!-- SCRIPT THEME -->
    <script>
        const sunIcon = document.getElementById('sun-icon');
        const moonIcon = document.getElementById('moon-icon');

        function updateIcons() {
            if (document.documentElement.classList.contains('dark')) {
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
            } else {
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            }
        }

        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
            updateIcons();
        }

        document.addEventListener('DOMContentLoaded', updateIcons);
    </script>

    <x-system-notifications />
    <x-session-keepalive :protected="true" />
</body>
</html>
