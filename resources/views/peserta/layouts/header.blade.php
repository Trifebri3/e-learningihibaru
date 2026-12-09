<header class="bg-white/90 dark:bg-zinc-900/90 backdrop-blur-md shadow-[0_2px_20px_rgba(0,0,0,0.02)] dark:shadow-[0_4px_20px_rgba(0,0,0,0.2)] border-b border-eco-100 dark:border-zinc-800 sticky top-0 z-50 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">

            <!-- BAGIAN KIRI: LOGO DAN NAVIGASI UTAMA -->
            <div class="flex items-center gap-8">
                <!-- Logo Institut Hijau Indonesia Tanpa Container (Invert otomatis di dark mode jika diperlukan) -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="block">
                        <img src="https://program.instituthijauindonesia.or.id/images/logo.webp"
                             alt="Logo Institut Hijau Indonesia"
                             class="h-12 w-auto object-contain transition-transform hover:scale-105 duration-300 dark:brightness-110">
                    </a>
                </div>

                <!-- Menu Navigasi Desktop -->
                <nav class="hidden md:flex space-x-1 h-full items-center">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-4 py-3 text-sm font-bold text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 rounded-xl transition">
                        Dashboard
                    </a>
                    <a href="{{ route('participant.classes.index') }}"
                       style="position: relative; z-index: 999;"
                       class="flex items-center px-4 py-3 text-sm font-bold text-slate-600 hover:bg-blue-50 hover:text-blue-700 rounded-xl transition group">
                        Kelasku
                    </a>
                    <a href="{{ route('participant.complaints.index') }}"
                       style="position: relative; z-index: 999;"
                       class="flex items-center px-4 py-3 text-sm font-bold text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 rounded-xl transition group">
                        Pengaduan
                    </a>

                    <!-- Dropdown Program Saya -->
                    @if(session()->has('my_programs') && count(session('my_programs')) > 0)
                        <div class="relative group h-full flex items-center" style="z-index: 1000;">
                            <button class="inline-flex items-center gap-1.5 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 rounded-xl transition duration-200">
                                <span>Program Saya</span>
                                <svg class="w-4 h-4 transition-transform group-hover:rotate-180 duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <!-- Dropdown Menu -->
                            <div class="absolute left-0 top-full mt-0 w-80 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl shadow-xl py-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform scale-95 group-hover:scale-100 origin-top-left">
                                <span class="block px-4 py-1.5 text-[10px] font-black uppercase tracking-wider text-zinc-400 dark:text-zinc-550 border-b border-zinc-100 dark:border-zinc-800/80 mb-2">Program Yang Diikuti</span>
                                <div class="max-h-72 overflow-y-auto space-y-1 px-2">
                                    @foreach(session('my_programs') as $prog)
                                        <a href="{{ route('program.dashboard', $prog['program_id']) }}" 
                                           class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-emerald-50 dark:hover:bg-zinc-800/60 transition group/item">
                                            <div class="w-10 h-10 rounded-lg bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 overflow-hidden flex-shrink-0 flex items-center justify-center">
                                                @if(!empty($prog['logo_path']))
                                                    <img src="https://program.instituthijauindonesia.or.id/storage/{{ $prog['logo_path'] }}" class="w-full h-full object-cover" alt="Logo">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center bg-emerald-50 dark:bg-zinc-900 text-emerald-600 font-bold text-xs uppercase">
                                                        {{ substr($prog['program_name'], 0, 2) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-grow min-w-0">
                                                <h4 class="text-xs font-extrabold text-zinc-800 dark:text-zinc-200 leading-tight group-hover/item:text-emerald-700 dark:group-hover/item:text-emerald-400 transition truncate">{{ $prog['program_name'] }}</h4>
                                                <span class="text-[9px] text-zinc-400 dark:text-zinc-500 font-medium">NIP: {{ $prog['nomor_induk'] ?? '---' }}</span>
                                            </div>
                                            <svg class="w-3.5 h-3.5 text-zinc-300 dark:text-zinc-700 group-hover/item:translate-x-1 group-hover/item:text-emerald-600 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </nav>
            </div>

            <!-- BAGIAN KANAN: PROFIL USER & MENU RESPONSIF -->
            <div class="flex items-center">
                @if(session()->has('user'))
                    <div class="flex items-center space-x-4">

                        <!-- Informasi Teks User (Sembunyi di HP) -->
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-black text-eco-900 dark:text-zinc-100 leading-none">
                                {{ session('user')['name'] }}
                            </p>
                            <p class="text-[11px] font-medium text-eco-700/60 dark:text-zinc-400 mt-1 tracking-wide">
                                {{ session('user')['email'] }}
                            </p>
                        </div>

                        <!-- Foto Avatar dengan Efek Hover Menyala -->
                        <div class="relative group">
                            <div class="absolute inset-0 bg-eco-600 dark:bg-emerald-500 rounded-full blur-sm opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>

                            <!-- Generator Avatar dinamis mendukung skema warna gelap jika tidak ada foto profil -->
                            <img class="h-10 w-10 rounded-full object-cover border-2 border-eco-100 dark:border-zinc-700 shadow-sm relative z-10"
                                 src="{{ session('user')['avatar'] ?? 'https://ui-avatars.com/api/?name='.urlencode(session('user')['name']).'&color=4a7c59&background=e6ede6&bold=true' }}"
                                 alt="{{ session('user')['name'] }}">
                        </div>

                        @if(Auth::check() && (Auth::user()->isSuperAdmin() || Auth::user()->isAdminProgram()))
                            <!-- Tombol Kembali ke Mode Admin (Desktop) -->
                            <form method="POST" action="{{ route('mode.switch.admin') }}" class="hidden sm:block">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-wider text-amber-800 dark:text-amber-300 hover:text-white bg-amber-50 dark:bg-amber-950/40 hover:bg-amber-500 px-3.5 py-2.5 rounded-xl border border-amber-200 dark:border-amber-800 transition-all duration-200">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                    </svg>
                                    <span>Mode Admin</span>
                                </button>
                            </form>
                        @endif

                        <!-- Tombol Keluar Desktop -->
                        <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                            @csrf
                            <button type="submit"
                                    class="text-xs font-bold uppercase tracking-wider text-red-600 dark:text-red-400 hover:text-white dark:hover:text-white bg-red-50 dark:bg-red-950/30 hover:bg-red-600 dark:hover:bg-red-600 px-4 py-2.5 rounded-xl border border-red-100 dark:border-red-900/50 transition-all duration-200 transform active:scale-[0.97]">
                                Keluar
                            </button>
                        </form>
                    </div>
                @endif

                <!-- Tombol Hamburger Menu (Hanya Muncul di HP) -->
                <div class="flex items-center md:hidden ml-4">
                    <button type="button"
                            onclick="toggleMobileMenu()"
                            class="inline-flex items-center justify-center p-2 rounded-xl text-eco-700 dark:text-zinc-400 hover:bg-eco-50 dark:hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-eco-600 dark:focus:ring-emerald-500 transition-all duration-200"
                            aria-controls="mobile-menu"
                            aria-expanded="false">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- PANEL MENU NAVIGASI MOBILE (Muncul Saat Hamburger Diklik) -->
    <div class="hidden md:hidden bg-white dark:bg-zinc-900 border-t border-eco-100 dark:border-zinc-800 px-4 pt-2 pb-4 space-y-1 shadow-lg transition-all duration-300" id="mobile-menu">
        <a href="{{ route('dashboard') }}"
           class="block px-4 py-3 rounded-xl text-base font-bold transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-eco-50 dark:bg-zinc-800 text-eco-900 dark:text-emerald-400' : 'text-eco-700/70 dark:text-zinc-400 hover:bg-eco-50 dark:hover:bg-zinc-800 hover:text-eco-900 dark:hover:text-zinc-100' }}">
            Dashboard
        </a>
        <a href="{{ route('participant.classes.index') }}"
           class="block px-4 py-3 rounded-xl text-base font-bold text-eco-700/70 dark:text-zinc-400 hover:bg-eco-50 dark:hover:bg-zinc-800 hover:text-eco-900 dark:hover:text-zinc-100 transition-all duration-200">
            Kelasku
        </a>
        <a href="{{ route('participant.complaints.index') }}"
           class="block px-4 py-3 rounded-xl text-base font-bold text-eco-700/70 dark:text-zinc-400 hover:bg-eco-50 dark:hover:bg-zinc-800 hover:text-eco-900 dark:hover:text-zinc-100 transition-all duration-200">
            Pengaduan
        </a>

        @if(session()->has('my_programs') && count(session('my_programs')) > 0)
            <div class="border-t border-zinc-100 dark:border-zinc-800 my-2 pt-2">
                <span class="block px-4 py-1 text-[10px] font-black uppercase tracking-wider text-zinc-400 dark:text-zinc-550 mb-1">Program Saya</span>
                @foreach(session('my_programs') as $prog)
                    <a href="{{ route('program.dashboard', $prog['program_id']) }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-emerald-50 dark:hover:bg-zinc-850 text-sm font-bold text-zinc-700 dark:text-zinc-300 transition">
                        <div class="w-6 h-6 rounded bg-zinc-100 dark:bg-zinc-800 overflow-hidden flex-shrink-0 flex items-center justify-center border border-zinc-200 dark:border-zinc-700">
                            @if(!empty($prog['logo_path']))
                                <img src="https://program.instituthijauindonesia.or.id/storage/{{ $prog['logo_path'] }}" class="w-full h-full object-cover" alt="Logo">
                            @else
                                <span class="text-[9px] font-bold text-emerald-600 uppercase">{{ substr($prog['program_name'], 0, 2) }}</span>
                            @endif
                        </div>
                        <span class="truncate">{{ $prog['program_name'] }}</span>
                    </a>
                @endforeach
            </div>
        @endif

        <!-- Detail Profil Tambahan Di Versi Mobile -->
        @if(session()->has('user'))
            <div class="pt-4 mt-4 border-t border-eco-50 dark:border-zinc-800 px-4 flex flex-col gap-3 sm:hidden">
                <div>
                    <p class="text-sm font-black text-eco-900 dark:text-zinc-100">{{ session('user')['name'] }}</p>
                    <p class="text-xs font-medium text-eco-700/60 dark:text-zinc-400 mt-0.5">{{ session('user')['email'] }}</p>
                </div>
                @if(Auth::check() && (Auth::user()->isSuperAdmin() || Auth::user()->isAdminProgram()))
                    <form method="POST" action="{{ route('mode.switch.admin') }}" class="w-full">
                        @csrf
                        <button type="submit"
                                class="w-full text-center text-sm font-extrabold uppercase tracking-wider text-amber-800 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/40 py-3 rounded-xl border border-amber-200 dark:border-amber-800 block">
                            Kembali ke Mode Admin
                        </button>
                    </form>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit"
                            class="w-full text-center text-sm font-bold uppercase tracking-wider text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-950/40 py-3 rounded-xl border border-red-100 dark:border-red-900/50 block">
                        Keluar Aplikasi
                    </button>
                </form>
            </div>
        @endif
    </div>
</header>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        if (menu.classList.contains('hidden')) {
            menu.classList.remove('hidden');
        } else {
            menu.classList.add('hidden');
        }
    }
</script>
