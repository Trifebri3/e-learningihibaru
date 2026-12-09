<header class="bg-white/90 dark:bg-zinc-900/90 backdrop-blur-md shadow-[0_2px_20px_rgba(0,0,0,0.02)] dark:shadow-[0_4px_20px_rgba(0,0,0,0.2)] border-b border-emerald-100 dark:border-zinc-800 sticky top-0 z-50 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">

            <!-- BAGIAN KIRI: LOGO DAN NAVIGASI UTAMA -->
            <div class="flex items-center gap-8">
                <!-- Logo Institut Hijau Indonesia -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('adminprogram.dashboard') }}" class="block">
                        <img src="https://program.instituthijauindonesia.or.id/images/logo.webp"
                             alt="Logo Institut Hijau Indonesia"
                             class="h-12 w-auto object-contain transition-transform hover:scale-105 duration-300 dark:brightness-110">
                    </a>
                </div>

                <!-- Menu Navigasi Desktop (Tema Hijau Tua / Emerald Eco) -->
                <nav class="hidden md:flex space-x-1 h-full">
                    <a href="{{ route('adminprogram.dashboard') }}"
                       class="inline-flex items-center px-4 h-full border-b-2 text-sm font-bold tracking-wide transition-all duration-200 {{ request()->routeIs('adminprogram.dashboard') ? 'border-emerald-600 text-emerald-700 dark:text-emerald-400' : 'border-transparent text-zinc-500 dark:text-zinc-400 hover:text-emerald-700 dark:hover:text-emerald-300 hover:border-emerald-200 dark:hover:border-zinc-700' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('adminprogram.classes.index') }}"
                       class="inline-flex items-center px-4 h-full border-b-2 text-sm font-bold tracking-wide transition-all duration-200 {{ request()->routeIs('adminprogram.classes.*') ? 'border-emerald-600 text-emerald-700 dark:text-emerald-400' : 'border-transparent text-zinc-500 dark:text-zinc-400 hover:text-emerald-700 dark:hover:text-emerald-300 hover:border-emerald-200 dark:hover:border-zinc-700' }}">
                        Manajemen Kelas
                    </a>
                </nav>
            </div>

            <!-- BAGIAN KANAN: PROFIL USER & MENU RESPONSIF -->
            <div class="flex items-center">
                @if(Auth::check())
                    <div class="flex items-center space-x-4">

                        <!-- Informasi Teks User (Nama Bold Hijau Tua + Auto Centang Biru) -->
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-black text-emerald-700 dark:text-emerald-400 leading-none inline-flex items-center justify-end gap-1">
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 text-sky-500 shrink-0" viewBox="0 0 24 24" fill="currentColor" title="Admin Program Resmi Terverifikasi" aria-hidden="true">
                                    <path d="M22.5 12.5c0-1.58-.875-2.95-2.148-3.6.154-.435.238-.905.238-1.4 0-2.21-1.71-3.998-3.818-3.998-.47 0-.92.084-1.336.25C14.818 2.415 13.51 1.5 12 1.5s-2.816.917-3.437 2.25c-.415-.165-.866-.25-1.336-.25-2.11 0-3.818 1.79-3.818 4 0 .494.083.964.237 1.4-1.272.65-2.147 2.018-2.147 3.6 0 1.495.782 2.798 1.942 3.486-.02.17-.032.34-.032.514 0 2.21 1.708 4 3.818 4 .47 0 .92-.086 1.335-.25.62 1.334 1.926 2.25 3.437 2.25 1.512 0 2.818-.916 3.437-2.25.415.163.865.248 1.336.248 2.11 0 3.818-1.79 3.818-4 0-.174-.012-.344-.033-.513 1.158-.687 1.943-1.99 1.943-3.484zm-6.616-3.334l-4.334 6.5c-.145.217-.382.334-.625.334-.143 0-.288-.04-.416-.126l-.115-.094-2.415-2.415c-.293-.293-.293-.768 0-1.06s.768-.294 1.06 0l1.77 1.767 3.825-5.74c.23-.345.696-.436 1.04-.207.346.23.44.696.21 1.04z"/>
                                </svg>
                            </p>
                            <p class="text-[11px] font-medium text-zinc-500 dark:text-zinc-400 mt-1 tracking-wide">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <!-- Foto Avatar dengan Efek Hover Menyala Hijau -->
                        <div class="relative group">
                            <div class="absolute inset-0 bg-emerald-500 rounded-full blur-sm opacity-0 group-hover:opacity-30 transition-opacity duration-300"></div>

                            <img class="h-10 w-10 rounded-full object-cover border-2 border-emerald-200 dark:border-emerald-500/40 shadow-sm relative z-10"
                                 src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&color=047857&background=e6f4ea&bold=true' }}"
                                 alt="{{ Auth::user()->name }}">
                        </div>

                        <!-- Tombol Switch ke Mode Peserta (Desktop) -->
                        <form method="POST" action="{{ route('mode.switch.participant') }}" class="hidden sm:block">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 hover:text-white bg-emerald-50 dark:bg-emerald-950/30 hover:bg-emerald-600 px-3.5 py-2.5 rounded-xl border border-emerald-200 dark:border-emerald-900/50 transition-all duration-200">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                                <span>Mode Peserta</span>
                            </button>
                        </form>

                        <!-- Tombol Keluar Desktop -->
                        <form method="POST" action="{{ route('admin.logout') }}" class="hidden sm:block">
                            @csrf
                            <button type="submit"
                                    class="text-xs font-bold uppercase tracking-wider text-red-600 dark:text-red-400 hover:text-white dark:hover:text-white bg-red-50 dark:bg-red-950/30 hover:bg-red-600 dark:hover:bg-red-600 px-4 py-2.5 rounded-xl border border-red-100 dark:border-red-900/50 transition-all duration-200 transform active:scale-[0.97]">
                                Keluar
                            </button>
                        </form>
                    </div>
                @endif

                <!-- Tombol Hamburger Menu Mobile -->
                <div class="flex items-center md:hidden ml-4">
                    <button type="button"
                            onclick="toggleMobileMenu()"
                            class="inline-flex items-center justify-center p-2 rounded-xl text-zinc-600 dark:text-zinc-400 hover:bg-emerald-50 dark:hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all duration-200"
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

    <!-- PANEL MENU NAVIGASI MOBILE (Tema Hijau Tua / Emerald) -->
    <div class="hidden md:hidden bg-white dark:bg-zinc-900 border-t border-emerald-100 dark:border-zinc-800 px-4 pt-2 pb-4 space-y-1 shadow-lg transition-all duration-300" id="mobile-menu">
        <a href="{{ route('adminprogram.dashboard') }}"
           class="block px-4 py-3 rounded-xl text-base font-bold transition-all duration-200 {{ request()->routeIs('adminprogram.dashboard') ? 'bg-emerald-50 dark:bg-zinc-800 text-emerald-700 dark:text-emerald-400' : 'text-zinc-600 dark:text-zinc-400 hover:bg-emerald-50 dark:hover:bg-zinc-800 hover:text-emerald-700 dark:hover:text-zinc-100' }}">
            Dashboard
        </a>
        <a href="{{ route('adminprogram.classes.index') }}"
           class="block px-4 py-3 rounded-xl text-base font-bold transition-all duration-200 {{ request()->routeIs('adminprogram.classes.*') ? 'bg-emerald-50 dark:bg-zinc-800 text-emerald-700 dark:text-emerald-400' : 'text-zinc-600 dark:text-zinc-400 hover:bg-emerald-50 dark:hover:bg-zinc-800 hover:text-emerald-700 dark:hover:text-zinc-100' }}">
            Manajemen Kelas
        </a>

        @php
            $manageableIds = Auth::user()->getManageableProgramIds();
            $cachedPrograms = cache()->remember('all_master_programs', 3600, function () {
                try {
                    $response = \Illuminate\Support\Facades\Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
                    if ($response->successful()) {
                        return $response->json()['data'];
                    }
                } catch (\Exception $e) {
                    //
                }
                return [];
            });
            
            $myPrograms = collect($cachedPrograms);
            if ($manageableIds !== '*') {
                $myPrograms = $myPrograms->filter(function ($p) use ($manageableIds) {
                    return in_array((int)$p['id'], $manageableIds);
                });
            }
        @endphp

        @if($myPrograms->count() > 0)
        <details class="group [&_summary::-webkit-details-marker]:hidden" {{ request()->routeIs('adminprogram.programs.resources.*') ? 'open' : '' }}>
            <summary class="flex items-center justify-between px-4 py-3 rounded-xl text-base font-bold transition-all duration-200 cursor-pointer {{ request()->routeIs('adminprogram.programs.resources.*') ? 'bg-emerald-50 dark:bg-zinc-800 text-emerald-700 dark:text-emerald-400' : 'text-zinc-650 dark:text-zinc-400 hover:bg-emerald-50 dark:hover:bg-zinc-800 hover:text-emerald-700 dark:hover:text-zinc-100' }}">
                <span>Resources Program</span>
                <span class="transition group-open:-rotate-180">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
                </span>
            </summary>
            <div class="mt-1 pl-6 space-y-1.5 border-l border-zinc-100 dark:border-zinc-800 ml-6">
                @foreach($myPrograms as $p)
                    <a href="{{ route('adminprogram.programs.resources.index', $p['id']) }}"
                       class="block px-3 py-2 rounded-lg text-sm font-bold transition-all duration-200 {{ request()->is('adminprogram/programs/'.$p['id'].'/resources*') ? 'text-emerald-600 dark:text-emerald-400 font-extrabold' : 'text-zinc-450 dark:text-zinc-500 hover:text-emerald-650 dark:hover:text-emerald-400' }}">
                        &bull; {{ $p['name'] ?? $p['program_name'] ?? '' }}
                    </a>
                @endforeach
            </div>
        </details>
        @endif

        <!-- Detail Profil Tambahan Di Versi Mobile -->
        @if(Auth::check())
            <div class="pt-4 mt-4 border-t border-emerald-100 dark:border-zinc-800 px-4 flex flex-col gap-3 sm:hidden">
                <div>
                    <p class="text-sm font-black text-emerald-700 dark:text-emerald-400">{{ Auth::user()->name }}</p>
                    <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 mt-0.5">{{ Auth::user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('mode.switch.participant') }}" class="w-full">
                    @csrf
                    <button type="submit"
                            class="w-full text-center text-sm font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40 py-3 rounded-xl border border-emerald-200 dark:border-emerald-900/50 block">
                        Switch ke Mode Peserta
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.logout') }}" class="w-full">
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
