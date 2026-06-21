@extends('adminprogram.layouts.app')

@section('title', 'E-Raport: ' . $user->name . ' - ' . ($program['name'] ?? $program['program_name'] ?? ''))

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    
    <!-- HEADER & ACTION -->
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <a href="{{ route('adminprogram.programs.monitoring', $program['id']) }}" 
               class="text-sm font-bold text-emerald-600 hover:text-emerald-800 dark:text-emerald-450 transition">&larr; Kembali ke Monitoring Program</a>
            <h1 class="text-3xl font-black text-slate-900 dark:text-zinc-100 tracking-tight mt-1">E-Raport Hasil Belajar</h1>
            <p class="text-xs text-slate-500 dark:text-zinc-400 font-medium">Laporan Akumulasi Progress & Nilai Peserta (Sisi Admin)</p>
        </div>
        
        <a href="{{ route('adminprogram.programs.user_report_pdf', [$program['id'], $user->id]) }}" 
           class="px-5 py-2.5 bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-700 hover:to-rose-800 text-white font-black text-xs uppercase tracking-wider rounded-xl shadow-lg transition flex items-center gap-2">
            <span>📄</span> Download Raport PDF
        </a>
    </div>

    <!-- BIODATA CARD & METRICS -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        
        <!-- Biodata -->
        <div class="lg:col-span-1 bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-slate-200/60 dark:border-zinc-800/80 shadow-sm flex flex-col justify-between">
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-emerald-50 dark:bg-zinc-800 flex items-center justify-center text-emerald-700 dark:text-emerald-400 text-xl font-bold">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 dark:text-zinc-100 text-base leading-snug">{{ $user->name }}</h3>
                        <p class="text-[10px] font-bold text-slate-400 dark:text-zinc-500">NIP: {{ $user->nip ?? '-' }}</p>
                    </div>
                </div>
                
                <div class="pt-4 border-t border-slate-100 dark:border-zinc-800 space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-medium">Program:</span>
                        <span class="font-bold text-slate-800 dark:text-zinc-300 text-right max-w-[150px] truncate">{{ $program['name'] ?? $program['program_name'] ?? '' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 font-medium">Email:</span>
                        <span class="font-semibold text-slate-800 dark:text-zinc-300">{{ $user->email }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400 font-medium">Akses Kelas:</span>
                        @if($programStatus && $programStatus->status === 'deactivated')
                            <span class="px-2 py-0.5 bg-rose-100 text-rose-800 dark:bg-rose-950/30 dark:text-rose-400 font-black text-[9px] uppercase tracking-wider rounded">
                                Dinonaktifkan
                            </span>
                        @else
                            <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 dark:bg-emerald-950/30 dark:text-emerald-400 font-black text-[9px] uppercase tracking-wider rounded">
                                Aktif
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            
            @if($programStatus && $programStatus->status === 'deactivated')
                <div class="mt-4 p-3 bg-rose-50 dark:bg-rose-950/10 border border-rose-100 dark:border-rose-900/20 rounded-xl text-[10px] text-rose-700 dark:text-rose-400 font-semibold leading-relaxed">
                    ⚠️ Akses kelas selanjutnya dinonaktifkan: "{{ $programStatus->reason }}"
                </div>
            @endif
        </div>

        <!-- Metrics -->
        <div class="lg:col-span-2 bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-slate-200/60 dark:border-zinc-800/80 shadow-sm grid grid-cols-2 gap-6">
            <div class="p-4 bg-slate-50 dark:bg-zinc-950/20 rounded-2xl flex flex-col justify-between">
                <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Rata-Rata Nilai Akhir</h4>
                <div class="mt-4">
                    <span class="text-3xl font-black text-slate-900 dark:text-zinc-100">{{ $overallGPA ?? '-' }}</span>
                    <span class="text-xs text-slate-400 font-bold">/ 100</span>
                </div>
                <p class="text-[10px] text-slate-400 font-medium mt-1">Akumulasi tugas & kuis lulus</p>
            </div>

            <div class="p-4 bg-slate-50 dark:bg-zinc-950/20 rounded-2xl flex flex-col justify-between">
                <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Rasio Kelulusan Sesi</h4>
                <div class="mt-4">
                    <span class="text-3xl font-black text-emerald-600 dark:text-emerald-400">{{ $completedClasses }}</span>
                    <span class="text-xs text-slate-400 font-bold">/ {{ count($classes) }} Kelas</span>
                </div>
                <div class="w-full bg-slate-200 dark:bg-zinc-800 rounded-full h-1.5 mt-2 overflow-hidden">
                    <div class="bg-emerald-600 h-1.5 rounded-full" style="width: {{ $completionRate }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- RAPORT DETAIL TABLE -->
    <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-sm border border-slate-200/60 dark:border-zinc-800/80 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-zinc-800 bg-slate-50/50 dark:bg-zinc-950/20">
            <h3 class="text-sm font-black text-slate-800 dark:text-zinc-200 uppercase tracking-wider">Detail Hasil Belajar per Kelas</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-zinc-800">
                <thead class="bg-slate-50/30 dark:bg-zinc-950/10">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-400 uppercase tracking-wider">Nama Kelas</th>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-400 uppercase tracking-wider">Modul Wajib</th>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-400 uppercase tracking-wider">Kehadiran</th>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-400 uppercase tracking-wider">Rata-Rata Nilai</th>
                        <th class="px-6 py-4 text-center text-xs font-black text-slate-400 uppercase tracking-wider">Status Kelas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-zinc-800/60">
                    @forelse($reportData as $row)
                        @php
                            $classStatusColor = $row['progress']['is_eligible']
                                ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/20 dark:text-emerald-400'
                                : 'bg-amber-100 text-amber-800 dark:bg-amber-950/20 dark:text-amber-400';
                            
                            $classStatusText = $row['progress']['is_eligible'] ? 'LULUS KELAS' : 'BELUM LULUS';
                        @endphp
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-zinc-850/10 transition">
                            <td class="px-6 py-4">
                                <div class="font-extrabold text-slate-950 dark:text-zinc-100 text-sm leading-snug">{{ $row['class']->title }}</div>
                                <div class="text-[10px] text-slate-400 font-bold mt-0.5">{{ $row['class']->execution_date->format('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs font-bold text-slate-700 dark:text-zinc-300">
                                {{ $row['progress']['materials_read'] }} / {{ $row['progress']['materials_total'] }} Modul
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs font-bold text-slate-700 dark:text-zinc-300">
                                {{ $row['progress']['attendance_present'] }} / {{ $row['progress']['attendance_total'] }} Hadir ({{ $row['progress']['attendance_percent'] }}%)
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($row['avg_score'] !== null)
                                    <span class="text-sm font-black text-slate-900 dark:text-zinc-200">{{ $row['avg_score'] }}</span>
                                    <span class="text-[10px] text-slate-400 dark:text-zinc-500 font-bold">/100</span>
                                @else
                                    <span class="text-xs text-slate-400 italic font-semibold">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="px-2.5 py-1 text-[9px] font-black rounded-lg uppercase tracking-wider {{ $classStatusColor }}">
                                    {{ $classStatusText }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-400 italic">
                                Belum ada kelas yang diselenggarakan di program ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
