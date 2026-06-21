@extends('adminprogram.layouts.app')

@section('title', 'Kelola Panitia - Admin Program')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight">Kelola Panitia</h1>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 font-medium">Manajemen data Tim Panitia untuk masing-masing program pembelajaran.</p>
        </div>
        <a href="{{ route('adminprogram.committees.create') }}" 
           class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Anggota Panitia
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-900/50 rounded-2xl flex items-center gap-3">
            <span class="text-emerald-600 dark:text-emerald-400 text-lg">✅</span>
            <p class="text-xs font-extrabold text-emerald-800 dark:text-emerald-300">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Search Filter -->
    <div class="bg-white dark:bg-zinc-900 p-4 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm flex flex-col sm:flex-row items-center gap-4">
        <form action="{{ route('adminprogram.committees.index') }}" method="GET" class="w-full flex flex-col sm:flex-row gap-3">
            <div class="relative flex-grow">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari berdasarkan nama, jabatan atau biografi..." 
                       class="w-full pl-10 pr-4 py-2.5 text-sm bg-zinc-50 dark:bg-zinc-950/20 border border-zinc-200 dark:border-zinc-800 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-zinc-800 dark:text-zinc-200">
                <span class="absolute left-3.5 top-3.5 text-zinc-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
            </div>
            <div class="flex gap-2 w-full sm:w-auto">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-zinc-900 dark:bg-zinc-850 text-white hover:bg-zinc-850 dark:hover:bg-zinc-700 text-xs font-extrabold uppercase rounded-xl transition-all">
                    Cari
                </button>
                @if(!empty($search))
                    <a href="{{ route('adminprogram.committees.index') }}" class="w-full sm:w-auto px-6 py-2.5 bg-zinc-100 dark:bg-zinc-800 text-zinc-650 dark:text-zinc-300 hover:bg-zinc-200 text-xs font-extrabold uppercase rounded-xl transition-all text-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-zinc-100 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950/20 text-zinc-400 dark:text-zinc-500">
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider w-16">Foto</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider">Nama Anggota</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider">Jabatan</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider">Program</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider">Media Sosial</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800/50">
                    @forelse($committees as $member)
                        @php
                            $programName = 'Program #' . $member->program_id;
                            if (isset($masterPrograms)) {
                                $prog = $masterPrograms->firstWhere('id', $member->program_id);
                                if ($prog) {
                                    $programName = $prog['name'] ?? $prog['program_name'] ?? $programName;
                                }
                            }
                        @endphp
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-950/10 transition-colors">
                            <td class="px-6 py-4">
                                <div class="w-10 h-10 rounded-full bg-zinc-100 dark:bg-zinc-800 overflow-hidden shrink-0 border border-zinc-200/65 dark:border-zinc-700">
                                    @if($member->photo_path)
                                        <img src="{{ asset('storage/'.$member->photo_path) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-zinc-400">
                                            👤
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-extrabold text-zinc-900 dark:text-zinc-100 text-sm truncate max-w-xs">{{ $member->name }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 text-[10px] font-extrabold rounded-lg uppercase">
                                    {{ $member->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs font-semibold text-zinc-650 dark:text-zinc-400 truncate max-w-xs">
                                    {{ $programName }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-1 text-[10px] font-semibold text-zinc-650 dark:text-zinc-400">
                                    @if(!empty($member->social_media['instagram']))
                                        <span class="inline-flex items-center gap-1.5 text-pink-600 dark:text-pink-400">
                                            📸 {{ $member->social_media['instagram'] }}
                                        </span>
                                    @endif
                                    @if(!empty($member->social_media['linkedin']))
                                        <span class="inline-flex items-center gap-1.5 text-blue-600 dark:text-blue-400">
                                            💼 LinkedIn
                                        </span>
                                    @endif
                                    @if(empty($member->social_media['instagram']) && empty($member->social_media['linkedin']))
                                        <span class="text-zinc-400 dark:text-zinc-650 font-normal italic">-</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2.5">
                                    <a href="{{ route('adminprogram.committees.edit', $member->id) }}" 
                                       class="px-3.5 py-2 bg-zinc-50 hover:bg-emerald-50 text-zinc-700 hover:text-emerald-700 dark:bg-zinc-800 dark:hover:bg-emerald-950/30 dark:text-zinc-350 dark:hover:text-emerald-450 font-black text-[10px] uppercase tracking-wider rounded-xl transition-all shadow-sm border border-zinc-200/30 dark:border-zinc-700/50">
                                        Edit
                                    </a>
                                    <form action="{{ route('adminprogram.committees.destroy', $member->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus anggota panitia ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3.5 py-2 bg-zinc-50 hover:bg-rose-50 text-zinc-500 hover:text-rose-600 dark:bg-zinc-800 dark:hover:bg-rose-950/30 dark:text-zinc-400 dark:hover:text-rose-450 font-black text-[10px] uppercase tracking-wider rounded-xl transition-all shadow-sm border border-zinc-200/30 dark:border-zinc-700/50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center border-dashed">
                                <div class="text-zinc-450 dark:text-zinc-550 font-bold italic">Belum ada anggota panitia yang terdaftar.</div>
                                <p class="text-[10px] text-zinc-400 dark:text-zinc-500 mt-1 uppercase">Klik tombol "Tambah Anggota Panitia" di atas untuk memulai.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($committees instanceof \Illuminate\Pagination\LengthAwarePaginator && $committees->hasPages())
            <div class="p-4 border-t border-zinc-100 dark:border-zinc-800 bg-zinc-50/20 dark:bg-zinc-950/10">
                {{ $committees->appends(['search' => $search])->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
