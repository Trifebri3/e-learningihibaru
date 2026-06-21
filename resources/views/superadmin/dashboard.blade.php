@extends('superadmin.layouts.app')

@section('title', 'Dashboard Super Admin')

@section('content')
<div class="space-y-8">
    <!-- Welcome Header -->
    <div class="relative overflow-hidden bg-gradient-to-r from-amber-800 via-amber-900 to-yellow-950 rounded-3xl p-8 md:p-10 shadow-xl border border-amber-700/30">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-amber-500/20 via-transparent to-transparent"></div>
        <div class="relative z-10 space-y-2 max-w-2xl">
            <span class="inline-block px-3 py-1 bg-amber-500/20 text-amber-300 font-extrabold text-[10px] uppercase tracking-widest rounded-lg">Panel Super Control</span>
            <h1 class="text-3xl md:text-4xl font-black text-white leading-tight uppercase tracking-tight">Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p class="text-sm text-amber-100/80 leading-relaxed font-medium">
                Melalui panel ini Anda dapat mendelegasikan hak akses program, memantau aktivitas sistem, serta mengontrol dan merespons pusat pengaduan.
            </p>
        </div>
    </div>

    <!-- STATS COUNTER ROW -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Stat: Users -->
        <div class="bg-white dark:bg-zinc-900 p-5 rounded-2xl border border-amber-100 dark:border-zinc-800/80 shadow-sm flex items-center gap-4 transition-transform hover:scale-[1.01]">
            <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 flex items-center justify-center text-lg shadow-sm">
                👥
            </div>
            <div>
                <span class="text-[9px] font-black text-zinc-400 uppercase tracking-wider block">Total Pengguna</span>
                <span class="text-2xl font-black text-zinc-800 dark:text-zinc-100">{{ $totalUsers }}</span>
            </div>
        </div>
        <!-- Stat: Admin Programs -->
        <div class="bg-white dark:bg-zinc-900 p-5 rounded-2xl border border-amber-100 dark:border-zinc-800/80 shadow-sm flex items-center gap-4 transition-transform hover:scale-[1.01]">
            <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 flex items-center justify-center text-lg shadow-sm">
                🛡️
            </div>
            <div>
                <span class="text-[9px] font-black text-zinc-400 uppercase tracking-wider block">Admin Program</span>
                <span class="text-2xl font-black text-zinc-800 dark:text-zinc-100">{{ $totalAdmins }}</span>
            </div>
        </div>
        <!-- Stat: Delegations -->
        <div class="bg-white dark:bg-zinc-900 p-5 rounded-2xl border border-amber-100 dark:border-zinc-800/80 shadow-sm flex items-center gap-4 transition-transform hover:scale-[1.01]">
            <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 flex items-center justify-center text-lg shadow-sm">
                🔑
            </div>
            <div>
                <span class="text-[9px] font-black text-zinc-400 uppercase tracking-wider block">Delegasi Akses</span>
                <span class="text-2xl font-black text-zinc-800 dark:text-zinc-100">{{ $totalDelegations }}</span>
            </div>
        </div>
        <!-- Stat: Complaints -->
        <div class="bg-white dark:bg-zinc-900 p-5 rounded-2xl border border-amber-100 dark:border-zinc-800/80 shadow-sm flex items-center gap-4 transition-transform hover:scale-[1.01]">
            <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 flex items-center justify-center text-lg shadow-sm relative">
                💬
                @if($pendingComplaints > 0)
                    <span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[9px] font-bold text-white shadow-sm">
                        {{ $pendingComplaints }}
                    </span>
                @endif
            </div>
            <div>
                <span class="text-[9px] font-black text-zinc-400 uppercase tracking-wider block">Aduan Masuk</span>
                <span class="text-2xl font-black text-zinc-800 dark:text-zinc-100">
                    {{ $totalComplaints }} 
                    <span class="text-xs text-zinc-450 dark:text-zinc-500 font-bold">({{ $pendingComplaints }} baru)</span>
                </span>
            </div>
        </div>
    </div>

    <!-- MAIN TWO COLUMNS GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Column: Complaints & Logs -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- Complaints Feed -->
            <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-amber-100 dark:border-zinc-800/80 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-zinc-100 dark:border-zinc-800/60 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-black text-zinc-800 dark:text-zinc-155 uppercase tracking-wider">Aduan Masuk Terbaru</h2>
                        <p class="text-[10px] text-zinc-400 dark:text-zinc-500 font-bold uppercase mt-0.5">Pantau laporan pengaduan dari seluruh program</p>
                    </div>
                    <a href="{{ route('superadmin.complaints.index') }}" class="text-[10px] font-extrabold uppercase tracking-wider text-amber-600 hover:text-amber-700">Lihat Semua &rarr;</a>
                </div>
                
                <div class="divide-y divide-zinc-100 dark:divide-zinc-800/60">
                    @forelse($latestComplaints as $complaint)
                        <div class="p-6 hover:bg-zinc-50/50 dark:hover:bg-zinc-800/20 transition-all flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 bg-amber-50 dark:bg-amber-950/20 text-amber-600 dark:text-amber-400 font-black text-[9px] uppercase tracking-wider rounded border border-amber-100 dark:border-amber-900/40">
                                        {{ $complaint->type }}
                                    </span>
                                    <span class="text-[10px] font-bold text-zinc-400">
                                        {{ $complaint->created_at->diffForHumans() }}
                                    </span>
                                </div>
                                <h3 class="text-xs font-black text-zinc-800 dark:text-zinc-100 uppercase tracking-wide">
                                    {{ $complaint->subject }}
                                </h3>
                                <p class="text-[11px] text-zinc-500 dark:text-zinc-400 leading-normal line-clamp-1">
                                    {{ $complaint->content }}
                                </p>
                                <div class="text-[9px] font-extrabold text-zinc-400 flex items-center gap-1.5 pt-1">
                                    <span>Oleh: <strong>{{ $complaint->user_name }}</strong></span>
                                    <span>•</span>
                                    <span class="text-amber-600 dark:text-amber-450">{{ $complaint->program_name }}</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-3">
                                @if($complaint->status === 'pending')
                                    <span class="px-2.5 py-1 bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400 font-black text-[9px] uppercase tracking-wider rounded-lg shadow-sm">
                                        🔴 PENDING
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400 font-black text-[9px] uppercase tracking-wider rounded-lg shadow-sm">
                                        🟢 TERJAWAB
                                    </span>
                                @endif
                                <a href="{{ route('superadmin.complaints.show', $complaint->id) }}" 
                                   class="px-3 py-1.5 bg-zinc-950 dark:bg-zinc-850 hover:bg-amber-600 dark:hover:bg-amber-600 text-white font-black text-[10px] uppercase tracking-widest rounded-lg transition-colors">
                                    Buka
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center">
                            <p class="text-zinc-400 dark:text-zinc-500 font-bold italic text-xs">Belum ada pengaduan masuk saat ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Activity Logs feed -->
            <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-amber-100 dark:border-zinc-800/80 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-zinc-100 dark:border-zinc-800/60 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-black text-zinc-800 dark:text-zinc-155 uppercase tracking-wider">Log Aktivitas Pengguna Terbaru</h2>
                        <p class="text-[10px] text-zinc-400 dark:text-zinc-500 font-bold uppercase mt-0.5">Live monitoring aktivitas seluruh peserta lms</p>
                    </div>
                    <span class="text-[8px] font-black bg-amber-50 dark:bg-amber-950/20 text-amber-600 dark:text-amber-400 px-2 py-1 rounded-md border border-amber-100/40">LIVE</span>
                </div>

                <div class="p-6 space-y-4">
                    @forelse($latestLogs as $log)
                        @php
                            $indicator = '📖';
                            $indicatorColor = 'text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/30 border-emerald-100/50';
                            if ($log->activity === 'Mengumpulkan Tugas') {
                                $indicator = '📝';
                                $indicatorColor = 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-950/30 border-blue-100/50';
                            } elseif ($log->activity === 'Mengerjakan Kuis') {
                                $indicator = '⏱️';
                                $indicatorColor = 'text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-950/30 border-purple-100/50';
                            } elseif ($log->activity === 'Mengisi Presensi') {
                                $indicator = '📍';
                                $indicatorColor = 'text-teal-600 dark:text-teal-400 bg-teal-50 dark:bg-teal-950/30 border-teal-100/50';
                            } elseif ($log->activity === 'Akses Dinonaktifkan') {
                                $indicator = '🚫';
                                $indicatorColor = 'text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/30 border-rose-100/50';
                            } elseif ($log->activity === 'Akses Diaktifkan') {
                                $indicator = '🔓';
                                $indicatorColor = 'text-emerald-600 dark:text-emerald-450 bg-emerald-50 dark:bg-emerald-950/30 border-emerald-100/50';
                            }
                        @endphp
                        <div class="flex items-start gap-3 text-xs border-b border-zinc-50 dark:border-zinc-850 pb-3 last:border-b-0">
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center text-sm shadow-sm flex-shrink-0 border {{ $indicatorColor }}">
                                {{ $indicator }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex justify-between items-center gap-1.5">
                                    <span class="font-extrabold text-zinc-800 dark:text-zinc-150 truncate max-w-[150px] uppercase tracking-wide">{{ $log->user_name }}</span>
                                    <span class="text-[8px] font-bold text-zinc-400 flex-shrink-0">{{ $log->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-[10px] text-zinc-550 dark:text-zinc-400 leading-normal line-clamp-2 mt-0.5">
                                    {!! e($log->details) !!}
                                </p>
                                <span class="text-[8px] font-black text-amber-600 dark:text-amber-500 uppercase mt-1 block">
                                    {{ $log->program_name }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-[11px] text-zinc-400 italic text-center py-6 font-semibold">Belum ada aktivitas tercatat hari ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column: Quick Actions & Details -->
        <div class="space-y-6">
            <!-- Quick Actions Panel -->
            <div class="bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-amber-100 dark:border-zinc-800/80 shadow-sm space-y-4">
                <h3 class="text-xs font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-wider border-b border-zinc-155 dark:border-zinc-800/60 pb-2">Tindakan Cepat</h3>
                
                <div class="space-y-3">
                    <a href="{{ route('superadmin.admins.index') }}" 
                       class="flex items-center justify-between p-3 bg-zinc-50 dark:bg-zinc-950/40 hover:bg-amber-50 dark:hover:bg-amber-950/20 border border-zinc-100 dark:border-zinc-850 hover:border-amber-250 dark:hover:border-amber-900/60 rounded-xl transition-all group">
                        <div class="flex items-center gap-3">
                            <span class="text-base group-hover:scale-110 transition-transform">🛡️</span>
                            <span class="text-xs font-extrabold text-zinc-700 dark:text-zinc-300 group-hover:text-amber-700 dark:group-hover:text-amber-400">Delegasikan Akses Admin</span>
                        </div>
                        <span class="text-[10px] text-zinc-400 font-black">&rarr;</span>
                    </a>
                    
                    <a href="{{ route('superadmin.admins.index') }}#create-admin" 
                       class="flex items-center justify-between p-3 bg-zinc-50 dark:bg-zinc-950/40 hover:bg-amber-50 dark:hover:bg-amber-950/20 border border-zinc-100 dark:border-zinc-850 hover:border-amber-250 dark:hover:border-amber-900/60 rounded-xl transition-all group">
                        <div class="flex items-center gap-3">
                            <span class="text-base group-hover:scale-110 transition-transform">👤</span>
                            <span class="text-xs font-extrabold text-zinc-700 dark:text-zinc-300 group-hover:text-amber-700 dark:group-hover:text-amber-400">Buat Akun Admin Baru</span>
                        </div>
                        <span class="text-[10px] text-zinc-400 font-black">&rarr;</span>
                    </a>

                    <a href="{{ route('superadmin.complaints.index') }}" 
                       class="flex items-center justify-between p-3 bg-zinc-50 dark:bg-zinc-950/40 hover:bg-amber-50 dark:hover:bg-amber-950/20 border border-zinc-100 dark:border-zinc-850 hover:border-amber-250 dark:hover:border-amber-900/60 rounded-xl transition-all group">
                        <div class="flex items-center gap-3">
                            <span class="text-base group-hover:scale-110 transition-transform">💬</span>
                            <span class="text-xs font-extrabold text-zinc-700 dark:text-zinc-300 group-hover:text-amber-700 dark:group-hover:text-amber-400">Pusat Laporan Pengaduan</span>
                        </div>
                        <span class="text-[10px] text-zinc-400 font-black">&rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Informational Banner -->
            <div class="bg-gradient-to-br from-amber-50/50 to-amber-100/30 dark:from-zinc-900 dark:to-zinc-900/50 p-6 rounded-3xl border border-amber-200/40 dark:border-zinc-850 shadow-sm space-y-3">
                <span class="text-lg">💡</span>
                <h4 class="text-xs font-black text-amber-800 dark:text-amber-400 uppercase tracking-wider">Peran Super Admin</h4>
                <p class="text-[11px] font-semibold text-zinc-650 dark:text-zinc-400 leading-relaxed">
                    Sebagai Super Admin, Anda memegang otoritas penuh atas LMS lokal. Anda bertanggung jawab untuk mempromosikan admin program, mendelegasikan hak kelola program spesifik dari API Master ke admin lokal, dan menindaklanjuti pengaduan yang diajukan oleh peserta/admin program.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
