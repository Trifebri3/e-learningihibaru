@extends('adminprogram.layouts.app')

@section('title', 'Dashboard Admin Program')

@section('content')
<div class="space-y-8">
    <!-- Welcome Header -->
    <div class="relative overflow-hidden bg-gradient-to-r from-emerald-800 to-teal-900 rounded-3xl p-8 md:p-10 shadow-xl border border-emerald-700/30">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-emerald-500/20 via-transparent to-transparent"></div>
        <div class="relative z-10 space-y-2 max-w-2xl">
            <span class="inline-block px-3 py-1 bg-emerald-500/20 text-emerald-300 font-extrabold text-[10px] uppercase tracking-widest rounded-lg">Panel Kontrol Utama</span>
            <h1 class="text-3xl md:text-4xl font-black text-white leading-tight uppercase tracking-tight">Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p class="text-sm text-emerald-100/80 leading-relaxed font-medium">
                Kelola kelas, materi, kuis, dan pantau perkembangan belajar peserta program Anda secara real-time melalui dashboard ini.
            </p>
        </div>
    </div>

    <!-- STATS COUNTER ROW -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Stat: Programs -->
        <div class="bg-white dark:bg-zinc-900 p-5 rounded-2xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-lg shadow-sm">
                📚
            </div>
            <div>
                <span class="text-[9px] font-black text-zinc-400 uppercase tracking-wider block">Total Program</span>
                <span class="text-2xl font-black text-zinc-800 dark:text-zinc-100">{{ $programs->count() }}</span>
            </div>
        </div>
        <!-- Stat: Classes -->
        <div class="bg-white dark:bg-zinc-900 p-5 rounded-2xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 flex items-center justify-center text-lg shadow-sm">
                🏫
            </div>
            <div>
                <span class="text-[9px] font-black text-zinc-400 uppercase tracking-wider block">Total Kelas</span>
                <span class="text-2xl font-black text-zinc-800 dark:text-zinc-100">{{ $totalClasses }}</span>
            </div>
        </div>
        <!-- Stat: Participants -->
        <div class="bg-white dark:bg-zinc-900 p-5 rounded-2xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-purple-50 dark:bg-purple-950/30 text-purple-600 dark:text-purple-400 flex items-center justify-center text-lg shadow-sm">
                👥
            </div>
            <div>
                <span class="text-[9px] font-black text-zinc-400 uppercase tracking-wider block">Total Peserta</span>
                <span class="text-2xl font-black text-zinc-800 dark:text-zinc-100">{{ $totalParticipants }}</span>
            </div>
        </div>
        <!-- Stat: Deactivated -->
        <div class="bg-white dark:bg-zinc-900 p-5 rounded-2xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 flex items-center justify-center text-lg shadow-sm">
                🚫
            </div>
            <div>
                <span class="text-[9px] font-black text-zinc-400 uppercase tracking-wider block">Dinonaktifkan</span>
                <span class="text-2xl font-black text-zinc-800 dark:text-zinc-100">{{ $totalDeactivated }}</span>
            </div>
        </div>
    </div>

    <!-- MAIN TWO COLUMNS GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Programs List (Left Column) -->
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between border-b border-zinc-100 dark:border-zinc-850 pb-4">
                <div>
                    <h2 class="text-lg font-black text-zinc-800 dark:text-zinc-100 uppercase tracking-wider">Program yang Anda Kelola</h2>
                    <p class="text-[10px] text-zinc-400 font-bold uppercase">Pilih program untuk memantau progress peserta atau mengelola kelas</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($programs as $prog)
                    @php
                        $bannerUrls = !empty($prog['banner_path'])
                            ? \App\Services\ImageOptimizationService::resolveMasterStorageUrls($prog['banner_path'])
                            : ['desktop' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=800&q=80&fm=webp', 'mobile' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=640&q=80&fm=webp'];
                    @endphp
                    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md hover:border-emerald-500/50 transition-all duration-300 group">
                        <div>
                            <!-- Banner -->
                            <div class="h-32 w-full relative overflow-hidden bg-zinc-800" style="aspect-ratio: 3 / 1;">
                                <x-responsive-banner
                                    :src="$bannerUrls['desktop']"
                                    :mobileSrc="$bannerUrls['mobile']"
                                    :alt="'Banner ' . ($prog['name'] ?? $prog['program_name'] ?? '')"
                                    :width="1200"
                                    :height="400"
                                    sizes="(max-width: 768px) 100vw, 600px"
                                    imgClass="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                                <span class="absolute top-4 right-4 px-2.5 py-1 bg-emerald-600 text-white font-black text-[9px] uppercase tracking-wider rounded-lg shadow-md">
                                    ID: {{ $prog['id'] }}
                                </span>
                            </div>

                            <!-- Info -->
                            <div class="p-5 space-y-1.5">
                                <h3 class="font-black text-zinc-900 dark:text-zinc-100 text-sm leading-snug group-hover:text-emerald-600 transition-colors uppercase truncate">
                                    {{ $prog['name'] ?? $prog['program_name'] ?? '' }}
                                </h3>
                                <p class="text-[11px] text-zinc-500 dark:text-zinc-400 leading-relaxed font-semibold line-clamp-3">
                                    {{ $prog['description'] ?? $prog['program_description'] ?? '' }}
                                </p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="p-5 pt-0 border-t border-zinc-100 dark:border-zinc-800/50 mt-3 grid grid-cols-3 gap-2">
                            <a href="{{ route('adminprogram.programs.monitoring', $prog['id']) }}" 
                               class="flex items-center justify-center gap-1 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-[9px] font-black uppercase tracking-wider rounded-xl shadow-md transition-all duration-200">
                                📊 Monitor
                            </a>
                            <a href="{{ route('adminprogram.classes.index') }}?program_id={{ $prog['id'] }}" 
                               class="flex items-center justify-center gap-1 py-2.5 bg-zinc-950 hover:bg-zinc-900 dark:bg-zinc-850 dark:hover:bg-zinc-800 text-white text-[9px] font-black uppercase tracking-wider rounded-xl shadow-md transition-all duration-200">
                                📚 Kelas
                            </a>
                            <a href="{{ route('adminprogram.programs.resources.index', $prog['id']) }}" 
                               class="flex items-center justify-center gap-1 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-[9px] font-black uppercase tracking-wider rounded-xl shadow-md transition-all duration-200">
                                🔗 Resources
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center border-2 border-dashed border-zinc-200 dark:border-zinc-800 rounded-3xl">
                        <p class="text-zinc-400 dark:text-zinc-500 font-bold italic">Anda belum memiliki hak akses kelola untuk program apapun.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Sidebar Actions & Logs Feed (Right Column) -->
        <div class="space-y-6">
            <!-- Quick Actions Panel -->
            <div class="bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm space-y-4">
                <h3 class="text-xs font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-wider border-b border-zinc-100 dark:border-zinc-800/60 pb-2">Tindakan Cepat</h3>
                <div class="space-y-3">
                    <a href="{{ route('adminprogram.users.index') }}" 
                       class="flex items-center justify-between p-3 bg-zinc-50 dark:bg-zinc-950/40 hover:bg-emerald-50 dark:hover:bg-emerald-950/20 border border-zinc-100 dark:border-zinc-850 hover:border-emerald-250 dark:hover:border-emerald-900/60 rounded-xl transition-all group">
                        <div class="flex items-center gap-3">
                            <span class="text-base group-hover:scale-110 transition-transform">👥</span>
                            <span class="text-xs font-extrabold text-zinc-700 dark:text-zinc-300 group-hover:text-emerald-700 dark:group-hover:text-emerald-400">Kelola Peserta (Logs)</span>
                        </div>
                        <span class="text-[10px] text-zinc-400 font-black">&rarr;</span>
                    </a>
                    
                    <a href="{{ route('adminprogram.classes.index') }}" 
                       class="flex items-center justify-between p-3 bg-zinc-50 dark:bg-zinc-950/40 hover:bg-emerald-50 dark:hover:bg-emerald-950/20 border border-zinc-100 dark:border-zinc-850 hover:border-emerald-250 dark:hover:border-emerald-900/60 rounded-xl transition-all group">
                        <div class="flex items-center gap-3">
                            <span class="text-base group-hover:scale-110 transition-transform">🏫</span>
                            <span class="text-xs font-extrabold text-zinc-700 dark:text-zinc-300 group-hover:text-emerald-700 dark:group-hover:text-emerald-400">Manajemen Kelas</span>
                        </div>
                        <span class="text-[10px] text-zinc-400 font-black">&rarr;</span>
                    </a>

                    <a href="{{ route('adminprogram.complaints.index') }}" 
                       class="flex items-center justify-between p-3 bg-zinc-50 dark:bg-zinc-950/40 hover:bg-emerald-50 dark:hover:bg-emerald-950/20 border border-zinc-100 dark:border-zinc-850 hover:border-emerald-250 dark:hover:border-emerald-900/60 rounded-xl transition-all group">
                        <div class="flex items-center gap-3">
                            <span class="text-base group-hover:scale-110 transition-transform">💬</span>
                            <span class="text-xs font-extrabold text-zinc-700 dark:text-zinc-300 group-hover:text-emerald-700 dark:group-hover:text-emerald-400">Pengaduan Peserta</span>
                        </div>
                        <span class="text-[10px] text-zinc-400 font-black">&rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Activity Logs Feed Panel -->
            <div class="bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm space-y-4">
                <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800/60 pb-2">
                    <h3 class="text-xs font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-wider">Log Aktivitas Terbaru</h3>
                    <span class="text-[8px] font-black bg-zinc-100 dark:bg-zinc-800 px-2 py-0.5 rounded text-zinc-500 dark:text-zinc-400">LIVE FEED</span>
                </div>

                @if($latestLogs->count() > 0)
                    <div class="space-y-4 max-h-[360px] overflow-y-auto pr-1">
                        @foreach($latestLogs as $log)
                            @php
                                $indicator = '📖';
                                $indicatorColor = 'text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/30';
                                if ($log->activity === 'Mengumpulkan Tugas') {
                                    $indicator = '📝';
                                    $indicatorColor = 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/30';
                                } elseif ($log->activity === 'Mengerjakan Kuis') {
                                    $indicator = '⏱️';
                                    $indicatorColor = 'text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-950/30';
                                } elseif ($log->activity === 'Mengisi Presensi') {
                                    $indicator = '📍';
                                    $indicatorColor = 'text-teal-600 dark:text-teal-400 bg-teal-50 dark:bg-teal-950/30';
                                } elseif ($log->activity === 'Akses Dinonaktifkan') {
                                    $indicator = '🚫';
                                    $indicatorColor = 'text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/30';
                                } elseif ($log->activity === 'Akses Diaktifkan') {
                                    $indicator = '🔓';
                                    $indicatorColor = 'text-emerald-600 dark:text-emerald-450 bg-emerald-50 dark:bg-emerald-950/30';
                                }
                            @endphp
                            <div class="flex items-start gap-3 text-xs border-b border-zinc-50 dark:border-zinc-850 pb-3 last:border-b-0">
                                <span class="w-8 h-8 rounded-lg flex items-center justify-center text-sm shadow-sm flex-shrink-0 {{ $indicatorColor }}">
                                    {{ $indicator }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex justify-between items-center gap-1.5">
                                        <span class="font-extrabold text-zinc-800 dark:text-zinc-150 truncate max-w-[120px]">{{ $log->user_name }}</span>
                                        <span class="text-[8px] font-bold text-zinc-400 flex-shrink-0">{{ $log->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-[10px] text-zinc-550 dark:text-zinc-400 leading-normal line-clamp-2 mt-0.5">
                                        {!! e($log->details) !!}
                                    </p>
                                    <span class="text-[8px] font-black text-emerald-605 dark:text-emerald-500 uppercase mt-1 block">
                                        {{ $log->program_name }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-[11px] text-zinc-400 italic text-center py-6 font-semibold">Belum ada aktivitas tercatat pada program yang Anda kelola.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
