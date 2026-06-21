<!-- ================= FOOTER DESKTOP (Hidden on Mobile) ================= -->
<footer class="hidden md:block bg-white dark:bg-zinc-900 border-t border-eco-100 dark:border-zinc-800 py-6 mt-12 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-xs text-eco-700/60 dark:text-zinc-400 font-medium">
        <div>
            &copy; 2026 Institut Hijau Indonesia. Hak Cipta Dilindungi.
        </div>
        <div class="flex space-x-6 mt-3 sm:mt-0">
            <a href="#" class="hover:text-eco-900 dark:hover:text-zinc-100 transition-colors">Ketentuan Layanan</a>
            <a href="#" class="hover:text-eco-900 dark:hover:text-zinc-100 transition-colors">Kebijakan Privasi</a>
            <a href="#" class="hover:text-eco-900 dark:hover:text-zinc-100 transition-colors">Bantuan</a>
        </div>
    </div>
</footer>

<!-- ================= TOMBOL NAVIGASI BAWAH / BOTTOM NAV APP (Only on Mobile) ================= -->
<div class="md:hidden fixed bottom-0 left-0 right-0 bg-white/95 dark:bg-zinc-900/95 backdrop-blur-md border-t border-eco-100 dark:border-zinc-800 shadow-[0_-4px_20px_rgba(0,0,0,0.04)] dark:shadow-[0_-4px_20px_rgba(0,0,0,0.3)] z-50 px-2 pb-safe-bottom transition-colors duration-300">
    <nav class="flex justify-around items-center h-16">

        <!-- Tombol Dashboard (Aktif) -->
        <a href="{{ route('dashboard') }}"
           class="flex flex-col items-center justify-center w-20 h-full transition-all duration-200 {{ request()->routeIs('dashboard') ? 'text-eco-600 dark:text-emerald-400 font-bold' : 'text-eco-700/50 dark:text-zinc-500' }}">
            <!-- Icon Dashboard -->
            <svg class="w-5 h-5 mb-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V16zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V16z" />
            </svg>
            <span class="text-[10px] tracking-wide">Dashboard</span>
        </a>

        <!-- Tombol Kelasku -->
        <a href="{{ route('participant.classes.index') }}"
           class="flex flex-col items-center justify-center w-20 h-full text-eco-700/50 dark:text-zinc-500 hover:text-eco-900 dark:hover:text-zinc-200 transition-all duration-200">
            <!-- Icon Buku / Kelas -->
            <svg class="w-5 h-5 mb-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <span class="text-[10px] tracking-wide">Kelasku</span>
        </a>

<!-- Tombol Pengaduan -->
<a href="{{ route('participant.complaints.index') }}"
   class="flex flex-col items-center justify-center w-20 h-full text-eco-700/50 dark:text-zinc-500 hover:text-eco-900 dark:hover:text-zinc-200 transition-all duration-200">

    <!-- Icon Pengaduan -->
    <svg class="w-5 h-5 mb-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M8 10h8M8 14h5M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4-.8L3 20l1.2-3.6A7.74 7.74 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
    </svg>

    <span class="text-[10px] tracking-wide">Pengaduan</span>
</a>

    </nav>
</div>

<!-- Tambahan Padding di bagian bawah body khusus mobile agar konten halaman tidak tertutup Navigasi Bawah -->
<div class="h-20 md:hidden bg-transparent dark:bg-zinc-950 transition-colors duration-300"></div>
