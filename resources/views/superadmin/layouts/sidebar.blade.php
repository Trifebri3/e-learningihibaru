<!-- ================= SIDEBAR SUPER ADMIN (Desktop Only) ================= -->
<aside class="hidden md:flex flex-col w-64 h-screen sticky top-0 bg-white dark:bg-zinc-900 border-r border-amber-100 dark:border-zinc-800 transition-colors duration-300">

    <!-- Bagian Atas: Identitas Aplikasi / Logo -->
    <div class="h-20 flex items-center px-6 border-b border-amber-100 dark:border-zinc-800">
        <a href="{{ route('superadmin.dashboard') }}" class="flex items-center gap-3 group">
            <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center shadow-md shadow-amber-500/20">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                </svg>
            </div>
            <span class="text-sm font-black tracking-wider uppercase text-zinc-800 dark:text-zinc-100 group-hover:text-amber-500 transition-colors">
                Panel Super
            </span>
        </a>
    </div>

    <!-- Bagian Tengah: Menu Navigasi Utama -->
    <nav class="flex-grow p-4 space-y-1.5 overflow-y-auto">

        <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-zinc-400 dark:text-zinc-500 mb-2">
            Utama
        </p>

        <!-- Menu Dashboard -->
        <a href="{{ route('superadmin.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold tracking-wide transition-all duration-200 {{ request()->routeIs('superadmin.dashboard') ? 'bg-amber-50 dark:bg-amber-950/20 text-amber-600 dark:text-amber-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-amber-50/50 dark:hover:bg-zinc-800/50 hover:text-amber-600 dark:hover:text-amber-300' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V16zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V16z" />
            </svg>
            <span>Dashboard</span>
        </a>

        <!-- Menu Delegasi Admin -->
        <a href="{{ route('superadmin.admins.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold tracking-wide transition-all duration-200 {{ request()->routeIs('superadmin.admins.*') ? 'bg-amber-50 dark:bg-amber-950/20 text-amber-600 dark:text-amber-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-amber-50/50 dark:hover:bg-zinc-800/50 hover:text-amber-600 dark:hover:text-amber-300' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m2 5h-4a2 2 0 01-2-2V5a2 2 0 012-2h4a2 2 0 012 2v3m-6 0h10a2 2 0 012 2v10a2 2 0 01-2 2H9a2 2 0 01-2-2V9" />
            </svg>
            <span>Delegasi Admin</span>
        </a>

        <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-zinc-400 dark:text-zinc-500 pt-4 mb-2">
            Pusat Data
        </p>

        <!-- Menu Laporan Pengaduan -->
        <a href="{{ route('superadmin.complaints.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold tracking-wide transition-all duration-200 {{ request()->routeIs('superadmin.complaints.*') ? 'bg-amber-50 dark:bg-amber-950/20 text-amber-600 dark:text-amber-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-amber-50/50 dark:hover:bg-zinc-800/50 hover:text-amber-600 dark:hover:text-amber-300' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            <span>Pusat Pengaduan</span>
        </a>

    </nav>

    <!-- Bagian Bawah: Ringkasan Profil Singkat & Logout -->
    @if(Auth::check())
        <div class="p-4 border-t border-amber-100 dark:border-zinc-800 space-y-3 bg-zinc-50/50 dark:bg-zinc-950/20">
            <div class="flex items-center gap-3 px-2">
                <img class="h-9 w-9 rounded-full object-cover border border-amber-200 dark:border-amber-500/30 shadow-sm"
                     src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&color=d97706&background=fef3c7&bold=true' }}"
                     alt="{{ Auth::user()->name }}">
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-black text-amber-600 dark:text-amber-400 truncate">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-[10px] font-medium text-zinc-400 dark:text-zinc-500 truncate mt-0.5">
                        {{ Auth::user()->email }}
                    </p>
                </div>
            </div>

            <!-- Tombol Keluar Langsung -->
            <form method="POST" action="{{ route('admin.logout') }}" class="w-full">
                @csrf
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 text-xs font-bold uppercase tracking-wider text-red-600 dark:text-red-400 hover:text-white bg-red-50 dark:bg-red-950/20 hover:bg-red-600 dark:hover:bg-red-600 py-2.5 rounded-xl border border-red-100/70 dark:border-red-900/40 transition-all duration-200 transform active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    @endif
</aside>
