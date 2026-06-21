@extends('adminprogram.layouts.app')

@section('title', 'Manajemen Kelas - Admin Program')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <!-- HEADER HALAMAN -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-black text-zinc-900 dark:text-zinc-100 tracking-tight">Manajemen Kelas</h1>
            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">
                Kelola daftar kelas dari program yang telah didelegasikan kepada Anda.
            </p>
        </div>
        <div>
            <a href="{{ route('adminprogram.classes.create') }}"
               class="inline-flex items-center justify-center px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-700 dark:hover:bg-emerald-600 text-white text-sm font-bold rounded-xl shadow-sm shadow-emerald-600/10 transition-all duration-200 transform active:scale-[0.98]">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
                </svg>
                Buat Kelas Baru
            </a>
        </div>
    </div>

    <!-- NOTIFIKASI SYSTEM -->
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 dark:bg-emerald-950/20 border-l-4 border-emerald-500 p-4 rounded-r-xl shadow-sm">
            <p class="text-sm text-emerald-700 dark:text-emerald-400 font-bold">{{ session('success') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 bg-red-50 dark:bg-red-950/20 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
            <p class="text-sm text-red-700 dark:text-red-400 font-bold">{{ session('error') }}</p>
        </div>
    @endif

    <!-- DAFTAR KELAS CONTAINER -->
    <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200/80 dark:border-zinc-800 overflow-hidden">
        <div class="min-w-full align-middle">

            @forelse($classes as $class)
                @php
                    // 1. Mencari Nama Program dari API Master
                    $program = $masterPrograms->firstWhere('id', $class->program_id);
                    $programName = $program ? $program['name'] : 'Program ID: ' . $class->program_id;

                    // 2. Menentukan Warna Badge Status
                    $statusColor = 'bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300';
                    if ($class->status === 'Sedang Berlangsung') {
                        $statusColor = 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-400 ring-1 ring-emerald-600/20';
                    } elseif ($class->status === 'Belum Dimulai') {
                        $statusColor = 'bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-400 ring-1 ring-amber-600/20';
                    } elseif ($class->status === 'Selesai') {
                        $statusColor = 'bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400';
                    }
                @endphp

                <!-- BARIS KELAS (CARD ROW) -->
                <div class="group flex flex-col lg:flex-row border-b border-zinc-100 dark:border-zinc-800/60 hover:bg-zinc-50/40 dark:hover:bg-zinc-800/20 transition-all duration-200 p-6 gap-6 items-start lg:items-center">

                    <!-- FOTO BANNER -->
                    <div class="flex-shrink-0 w-full lg:w-48 h-32 bg-zinc-100 dark:bg-zinc-800 rounded-xl overflow-hidden border border-zinc-200/60 dark:border-zinc-700 relative shadow-sm">
                        @if($class->banner_path)
                            <img src="{{ Storage::url($class->banner_path) }}" alt="Banner {{ $class->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-zinc-50 dark:bg-zinc-800 text-zinc-400 dark:text-zinc-500 flex-col">
                                <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-[10px] font-bold uppercase tracking-wider">No Banner</span>
                            </div>
                        @endif

                        <div class="absolute bottom-2 left-2 px-2 py-0.5 bg-zinc-900/80 backdrop-blur-sm text-white text-[9px] font-black uppercase tracking-widest rounded-md">
                            {{ $class->location_type }}
                        </div>
                    </div>

                    <!-- KONTEN INFORMASI KELAS -->
                    <div class="flex-grow space-y-2">
                        <div>
                            <span class="inline-flex items-center rounded-lg bg-emerald-50 dark:bg-emerald-950/40 px-2.5 py-0.5 text-xs font-bold text-emerald-700 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-900/30 mb-1.5">
                                {{ $programName }}
                            </span>
                            <h3 class="text-xl font-black text-zinc-800 dark:text-zinc-100 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors duration-200">
                                {{ $class->title }}
                            </h3>
                        </div>

                        <!-- METADATA WAKTU -->
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs md:text-sm text-zinc-600 dark:text-zinc-400 font-semibold">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1.5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                {{ $class->execution_date->translatedFormat('d F Y') }}
                            </div>
                            <div class="text-zinc-300 dark:text-zinc-700 hidden sm:block">&bull;</div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1.5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ \Carbon\Carbon::parse($class->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($class->end_time)->format('H:i') }} WIB
                            </div>
                        </div>

                        <!-- BADGE INDIKATOR -->
                        <div class="flex items-center gap-3 pt-1">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-extrabold tracking-wide uppercase {{ $statusColor }}">
                                @if($class->status === 'Sedang Berlangsung')
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400 mr-1.5 animate-ping"></span>
                                @endif
                                {{ $class->status }}
                            </span>

                            <span class="text-xs font-bold text-zinc-400 dark:text-zinc-500 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                {{ $class->speakers->count() }} Pemateri
                            </span>
                        </div>
                    </div>

                    <!-- GRID UTAMA TOMBOL MANAJEMEN -->
                    <div class="w-full lg:w-auto flex flex-col sm:flex-row lg:flex-col xl:flex-row gap-2 self-stretch lg:self-center justify-end items-center">

                        <!-- Sub-Grid Fitur Kelas -->
                        <div class="grid grid-cols-2 sm:flex sm:flex-row lg:grid lg:grid-cols-2 xl:flex xl:flex-row gap-2 w-full sm:w-auto flex-grow sm:flex-grow-0">
                            <a href="{{ route('adminprogram.classes.materials.index', $class->id) }}"
                               class="inline-flex items-center justify-center px-3 py-2 bg-blue-50 dark:bg-blue-950/20 border border-blue-100 dark:border-blue-900/30 rounded-xl text-xs font-bold text-blue-700 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-950/40 transition shadow-sm">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                Materi
                            </a>
                            <a href="{{ route('adminprogram.classes.attendances.index', $class->id) }}"
                               class="inline-flex items-center justify-center px-3 py-2 bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-100 dark:border-emerald-900/30 rounded-xl text-xs font-bold text-emerald-700 dark:text-emerald-400 hover:bg-emerald-100 dark:hover:bg-emerald-950/40 transition shadow-sm">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Presensi
                            </a>
                            <a href="{{ route('adminprogram.classes.assignments.index', $class->id) }}"
                               class="inline-flex items-center justify-center px-3 py-2 bg-amber-50 dark:bg-amber-950/20 border border-amber-100 dark:border-amber-900/30 rounded-xl text-xs font-bold text-amber-700 dark:text-amber-400 hover:bg-amber-100 dark:hover:bg-amber-950/40 transition shadow-sm">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                Tugas
                            </a>
                            <a href="{{ route('adminprogram.classes.quizzes.index', $class->id) }}"
                               class="inline-flex items-center justify-center px-3 py-2 bg-purple-50 dark:bg-purple-950/20 border border-purple-100 dark:border-purple-900/30 rounded-xl text-xs font-bold text-purple-700 dark:text-purple-400 hover:bg-purple-100 dark:hover:bg-purple-950/40 transition shadow-sm">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Kuis
                            </a>
                            <a href="{{ route('adminprogram.classes.resources.index', $class->id) }}"
                               class="inline-flex items-center justify-center col-span-2 sm:col-span-1 px-3 py-2 bg-teal-50 dark:bg-teal-950/20 border border-teal-100 dark:border-teal-900/30 rounded-xl text-xs font-bold text-teal-700 dark:text-teal-400 hover:bg-teal-100 dark:hover:bg-teal-950/40 transition shadow-sm">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                                Resources
                            </a>
                            <a href="{{ route('adminprogram.classes.progress', $class->id) }}"
                               class="inline-flex items-center justify-center col-span-2 sm:col-span-1 px-3 py-2 bg-rose-50 dark:bg-rose-950/20 border border-rose-100 dark:border-rose-900/30 rounded-xl text-xs font-bold text-rose-700 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-950/40 transition shadow-sm">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"></path></svg>
                                Monitoring
                            </a>
                        </div>

                        <!-- Pembatas Garis Kecil (Hanya Terlihat di Layar Desktop Besar) -->
                        <div class="hidden xl:block h-6 w-[1px] bg-zinc-200 dark:bg-zinc-700 mx-1"></div>

                        <!-- Sub-Grid Tombol Utama (Edit/Hapus) -->
                        <div class="flex flex-row gap-2 w-full sm:w-auto justify-end flex-shrink-0">
                            <a href="{{ route('adminprogram.classes.edit', $class->id) }}"
                               class="inline-flex items-center justify-center flex-1 sm:flex-none px-4 py-2 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl text-xs font-bold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-700/60 transition shadow-sm">
                                Edit
                            </a>
                            <form action="{{ route('adminprogram.classes.destroy', $class->id) }}" method="POST" class="flex-1 sm:flex-none" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini? Semua data terkait (narasumber, materi) akan hilang secara permanen.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center justify-center w-full px-4 py-2 bg-white dark:bg-zinc-800 border border-red-200 dark:border-red-900/30 rounded-xl text-xs font-bold text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/20 transition shadow-sm">
                                    Hapus
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            @empty
                <!-- LAYOUT JIKA DATA KOSONG -->
                <div class="text-center py-20 px-4 max-w-md mx-auto">
                    <div class="w-16 h-16 bg-emerald-50 dark:bg-emerald-950/20 rounded-2xl flex items-center justify-center mx-auto mb-4 text-emerald-600 dark:text-emerald-400">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-black text-zinc-900 dark:text-zinc-100">Belum Ada Kelas</h3>
                    <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">Anda belum membuat jadwal kelas apapun untuk program yang didelegasikan.</p>
                    <div class="mt-6">
                        <a href="{{ route('adminprogram.classes.create') }}"
                           class="inline-flex items-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl shadow-sm transition">
                            Buat Kelas Pertama
                        </a>
                    </div>
                </div>
            @endforelse

        </div>
    </div>

    <!-- PAGINASI -->
    @if($classes->hasPages())
        <div class="mt-6">
            {{ $classes->links() }}
        </div>
    @endif

</div>
@endsection
