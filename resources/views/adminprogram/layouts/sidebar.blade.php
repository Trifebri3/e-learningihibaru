<aside class="hidden md:flex flex-col w-64 h-screen sticky top-0 bg-white dark:bg-zinc-900 border-r border-emerald-100 dark:border-zinc-800 transition-colors duration-300">

    <div class="h-20 flex items-center px-6 border-b border-emerald-100 dark:border-zinc-800">
        <a href="{{ route('adminprogram.dashboard') }}" class="flex items-center gap-3 group">
            <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-emerald-600 to-emerald-800 flex items-center justify-center shadow-md shadow-emerald-600/20">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                </svg>
            </div>
            <span class="text-sm font-black tracking-wider uppercase text-zinc-800 dark:text-zinc-100 group-hover:text-emerald-600 transition-colors">
                Admin Program
            </span>
        </a>
    </div>

    <nav class="flex-grow p-4 space-y-1.5 overflow-y-auto">

        <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-zinc-400 dark:text-zinc-500 mb-2">
            Utama
        </p>

        <a href="{{ route('adminprogram.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold tracking-wide transition-all duration-200 {{ request()->routeIs('adminprogram.dashboard') ? 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-emerald-50/50 dark:hover:bg-zinc-800/50 hover:text-emerald-700 dark:hover:text-emerald-300' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V16zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V16z" />
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('adminprogram.intelligence.index') }}"
           class="flex items-center justify-between px-4 py-3 rounded-xl text-sm font-bold tracking-wide transition-all duration-200 {{ request()->routeIs('adminprogram.intelligence.*') ? 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-emerald-50/50 dark:hover:bg-zinc-800/50 hover:text-emerald-700 dark:hover:text-emerald-300' }}">
            <span class="flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                </svg>
                <span>Smart LMS AI</span>
            </span>
            <span class="px-1.5 py-0.5 text-[9px] font-black uppercase bg-emerald-100 text-emerald-700 rounded">AI</span>
        </a>

        <p class="px-3 text-[10px] font-bold uppercase tracking-widest text-zinc-400 dark:text-zinc-500 pt-4 mb-2">
            Manajemen Data
        </p>

        <a href="{{ route('adminprogram.users.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold tracking-wide transition-all duration-200 {{ request()->routeIs('adminprogram.users.*') ? 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-emerald-50/50 dark:hover:bg-zinc-800/50 hover:text-emerald-700 dark:hover:text-emerald-300' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <span>Kelola User</span>
        </a>

<a href="{{ route('adminprogram.classes.index') }}"
   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold tracking-wide transition-all duration-200 {{ request()->routeIs('adminprogram.classes.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-500 hover:bg-slate-50 hover:text-blue-600' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
    <span>Manajemen Kelas</span>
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
    <summary class="flex items-center justify-between px-4 py-3 rounded-xl text-sm font-bold tracking-wide transition-all duration-200 cursor-pointer {{ request()->routeIs('adminprogram.programs.resources.*') ? 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-emerald-50/50 dark:hover:bg-zinc-800/50 hover:text-emerald-700 dark:hover:text-emerald-300' }}">
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
            </svg>
            <span>Resources Program</span>
        </div>
        <span class="transition group-open:-rotate-180">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </span>
    </summary>
    <div class="mt-1.5 pl-6 space-y-1.5 border-l border-zinc-150 dark:border-zinc-800 ml-6">
        @foreach($myPrograms as $p)
            <a href="{{ route('adminprogram.programs.resources.index', $p['id']) }}"
               class="block px-3 py-2 rounded-lg text-xs font-bold transition-all duration-200 {{ request()->is('adminprogram/programs/'.$p['id'].'/resources*') ? 'text-emerald-600 dark:text-emerald-400 font-extrabold' : 'text-zinc-450 dark:text-zinc-500 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                &bull; {{ $p['name'] ?? $p['program_name'] ?? '' }}
            </a>
        @endforeach
    </div>
</details>
@endif

<a href="{{ route('adminprogram.speakers.index') }}"
   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold tracking-wide transition-all duration-200 {{ request()->routeIs('adminprogram.speakers.*') ? 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-emerald-50/50 dark:hover:bg-zinc-800/50 hover:text-emerald-700 dark:hover:text-emerald-300' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
    </svg>
    <span>Kelola Narasumber</span>
</a>

<a href="{{ route('adminprogram.committees.index') }}"
   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold tracking-wide transition-all duration-200 {{ request()->routeIs('adminprogram.committees.*') ? 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-emerald-50/50 dark:hover:bg-zinc-800/50 hover:text-emerald-700 dark:hover:text-emerald-300' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a3 3 0 100-6 3 3 0 000 6zm5-3h3m-3 3h3" />
    </svg>
    <span>Kelola Panitia</span>
</a>

<a href="{{ route('adminprogram.complaints.index') }}"
   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold tracking-wide transition-all duration-200 {{ request()->routeIs('adminprogram.complaints.*') ? 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-emerald-50/50 dark:hover:bg-zinc-800/50 hover:text-emerald-700 dark:hover:text-emerald-300' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
    <span>Pengaduan Program</span>
</a>

<a href="{{ route('adminprogram.evaluations.index') }}"
   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold tracking-wide transition-all duration-200 {{ request()->routeIs('adminprogram.evaluations.*') ? 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400' : 'text-zinc-500 dark:text-zinc-400 hover:bg-emerald-50/50 dark:hover:bg-zinc-800/50 hover:text-emerald-700 dark:hover:text-emerald-300' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
    </svg>
    <span>Evaluasi Program</span>
</a>

        <a href="#"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold tracking-wide text-zinc-500 dark:text-zinc-400 hover:bg-emerald-50/50 dark:hover:bg-zinc-800/50 hover:text-emerald-700 dark:hover:text-emerald-300 transition-all duration-200">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Verifikasi Nilai</span>
        </a>

    </nav>

    @if(Auth::check())
        <div class="p-4 border-t border-emerald-100 dark:border-zinc-800 space-y-3 bg-zinc-50/50 dark:bg-zinc-950/20">
            <div class="flex items-center gap-3 px-2">
                <img class="h-9 w-9 rounded-full object-cover border border-emerald-200 dark:border-emerald-500/30 shadow-sm"
                     src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&color=059669&background=ecfdf5&bold=true' }}"
                     alt="{{ Auth::user()->name }}">
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-black text-emerald-700 dark:text-emerald-400 truncate">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-[10px] font-medium text-zinc-400 dark:text-zinc-500 truncate mt-0.5">
                        {{ Auth::user()->email }}
                    </p>
                </div>
            </div>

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
