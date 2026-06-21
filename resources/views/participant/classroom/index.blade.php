@extends('peserta.layouts.app')
@section('title', 'Dashboard Kelas Peserta')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-3 sm:px-6 lg:px-8 space-y-8">

    {{-- Statistik Ringkasan Atas (Super Responsif & Elegan) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
        @foreach([
            'Total Kelas' => [$classes->count(), 'text-slate-900 dark:text-zinc-100', 'bg-slate-500/10 text-slate-700'],
            'Aktif Minggu Ini' => [$classes->filter(fn($c) => \Carbon\Carbon::parse($c->execution_date)->isCurrentWeek())->count(), 'text-emerald-600 dark:text-emerald-400', 'bg-emerald-500/10 text-emerald-700'],
            'Selesai' => [$classes->filter(fn($c) => \Carbon\Carbon::parse($c->execution_date)->isPast())->count(), 'text-slate-600 dark:text-zinc-400', 'bg-zinc-500/10 text-zinc-700']
        ] as $label => $data)
            <div class="bg-white dark:bg-zinc-900 p-5 md:p-6 rounded-2xl border border-slate-200 dark:border-zinc-800/80 shadow-sm flex items-center justify-between transition-all duration-200 hover:shadow-md">
                <div class="space-y-1">
                    <h3 class="text-slate-500 dark:text-zinc-400 text-[10px] md:text-xs font-black uppercase tracking-wider">{{ $label }}</h3>
                    <p class="text-2xl md:text-3xl font-black {{ $data[1] }} tracking-tight">{{ $data[0] }}</p>
                </div>
                <div class="p-2.5 rounded-xl {{ $data[2] }} font-black text-xs hidden sm:block">
                    {{-- Bintang/Emotikon dihapus agar minimalis dan formal --}}
                </div>
            </div>
        @endforeach
    </div>

    {{-- Main Grid Content Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8 items-start">

        {{-- Sisi Kiri: Daftar Kelas Pembelajaran --}}
        <div class="lg:col-span-2 space-y-5">
            <div>
                <h2 class="text-lg md:text-xl font-black text-slate-900 dark:text-zinc-100 tracking-tight">Daftar Kelas Pembelajaran</h2>
                <p class="text-xs text-slate-500 mt-0.5">Daftar modul pertemuan akademis yang tersedia untuk Anda.</p>
            </div>

            <div class="space-y-4">
                @forelse($classes as $class)
                    @php
                        $isBlocked = false;
                        $deactivation = isset($deactivations) ? $deactivations->get($class->program_id) : null;
                        if ($deactivation && $class->execution_date->startOfDay()->greaterThanOrEqualTo($deactivation->deactivated_at->startOfDay())) {
                            $isBlocked = true;
                        }
                    @endphp

                    <div class="group bg-white dark:bg-zinc-900 rounded-2xl border {{ $isBlocked ? 'border-slate-200 dark:border-zinc-800 opacity-65' : 'border-slate-200 dark:border-zinc-800 hover:shadow-xl hover:border-emerald-500/30 dark:hover:border-emerald-500/20' }} shadow-sm overflow-hidden flex flex-col sm:flex-row transition-all duration-300 will-change-transform">

                        {{-- Cover Image Section --}}
                        <div class="w-full sm:w-44 md:w-52 h-36 sm:h-auto bg-slate-950 relative flex-shrink-0">
                            <img src="{{ asset('storage/'.$class->banner_path) }}" class="w-full h-full object-cover opacity-90 transition-transform duration-500 group-hover:scale-105" alt="Banner Kelas">
                            <div class="absolute top-2 left-2 flex flex-col gap-1.5">
                                <span class="px-2 py-0.5 text-[9px] font-black tracking-wide text-white rounded shadow-sm uppercase {{ $class->status == 'Sedang Berlangsung' ? 'bg-emerald-600' : ($class->status == 'Belum Dimulai' ? 'bg-amber-500' : 'bg-slate-500') }}">
                                    {{ $class->status }}
                                </span>
                                @if($isBlocked)
                                    <span class="px-2 py-0.5 text-[9px] font-black tracking-wide text-white bg-rose-600 rounded shadow-sm uppercase">
                                        TERKUNCI
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Metadata Content Section --}}
                        <div class="p-5 md:p-6 flex-1 flex flex-col justify-between gap-4">
                            <div class="space-y-1">
                                <span class="text-[9px] md:text-[10px] font-black text-emerald-600 dark:text-emerald-400 uppercase tracking-widest block">{{ $class->location_type }}</span>
                                <h3 class="text-base font-black text-slate-900 dark:text-zinc-100 leading-snug {{ $isBlocked ? '' : 'group-hover:text-emerald-600' }} transition-colors line-clamp-1 md:line-clamp-2">{{ $class->title }}</h3>
                                <p class="text-xs text-slate-500 dark:text-zinc-400 leading-relaxed line-clamp-2">{{ $class->description }}</p>

                                @if($isBlocked)
                                    <div class="mt-2 p-2 bg-rose-50 dark:bg-rose-950/20 border border-rose-100 dark:border-rose-900/30 rounded-lg text-[10px] font-bold text-rose-700 dark:text-rose-400">
                                        <strong>Alasan Penangguhan:</strong> "{{ $deactivation->reason ?? 'Tidak memenuhi syarat' }}"
                                    </div>
                                @endif
                            </div>

                            {{-- Footer Card Component --}}
                            <div class="flex items-center justify-between gap-2 border-t border-slate-100 dark:border-zinc-800/60 pt-3">
                                <div class="text-[10px] md:text-[11px] text-slate-600 dark:text-zinc-400 font-bold bg-slate-100 dark:bg-zinc-800 px-3 py-1 rounded-full flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    {{ \Carbon\Carbon::parse($class->execution_date)->format('d M Y') }} • {{ substr($class->start_time, 0, 5) }}
                                </div>

                                @if($isBlocked)
                                    <button disabled class="px-3.5 py-1.5 bg-zinc-150 dark:bg-zinc-800 text-zinc-400 dark:text-zinc-600 text-[10px] font-black uppercase tracking-wider rounded-lg cursor-not-allowed">
                                        Akses Ditutup
                                    </button>
                                @else
                                    <a href="{{ route('participant.classes.show', $class->id) }}" class="px-3.5 py-1.5 bg-slate-900 dark:bg-zinc-800 text-white text-[10px] font-black uppercase tracking-wider rounded-lg hover:bg-emerald-600 dark:hover:bg-emerald-600 transition shadow-sm active:scale-[0.98]">
                                        Buka Kelas
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center p-12 bg-white dark:bg-zinc-900 rounded-2xl border-2 border-slate-200 dark:border-zinc-800 border-dashed">
                        <p class="text-slate-400 dark:text-zinc-500 font-bold text-sm">Belum ada kelas tersedia untuk jadwal saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Sisi Kanan: Kalender Akademik Widget --}}
        <div class="space-y-4">
            <div class="bg-white dark:bg-zinc-900 p-4 md:p-5 rounded-2xl border border-slate-200 dark:border-zinc-800/80 shadow-sm space-y-4">
                <div>
                    <h2 class="text-base font-black text-slate-900 dark:text-zinc-100 tracking-tight">Jadwal Kalender</h2>
                    <p class="text-[11px] text-slate-400">Agenda pengerjaan materi mendatang.</p>
                </div>
                {{-- Kalender Container --}}
                <div class="p-1 bg-slate-50 dark:bg-zinc-950 rounded-xl border border-slate-100 dark:border-zinc-900">
                    <div id="calendar" class="text-xs font-medium text-slate-700 dark:text-zinc-300"></div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- FullCalendar Assets --}}
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />

<style>
    /* Custom Styling Overrides Kalender agar Clean & Elegant */
    .fc { --fc-border-color: transparent !important; }
    .fc .fc-toolbar-title { font-size: 13px !important; font-weight: 800 !important; text-transform: uppercase; letter-spacing: 0.05em; color: #0f172a; }
    .fc .fc-button-primary { background-color: transparent !important; border: none !important; color: #475569 !important; padding: 2px !important; }
    .fc .fc-button-primary:hover { color: #10b981 !important; }
    .fc .fc-col-header-cell-cushion { font-size: 11px !important; font-weight: 700 !important; color: #64748b !important; text-decoration: none !important; }
    .fc .fc-daygrid-day-number { font-size: 11px !important; font-weight: 600 !important; color: #334155 !important; text-decoration: none !important; }
    .fc-theme-standard .fc-scrollgrid { border: none !important; }
    .html.dark .fc .fc-toolbar-title, .html.dark .fc .fc-daygrid-day-number { color: #f4f4f5 !important; }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    new FullCalendar.Calendar(document.getElementById('calendar'), {
      initialView: 'dayGridMonth',
      headerToolbar: { left: 'prev', center: 'title', right: 'next' },
      height: 320,
      contentHeight: 'auto',
      events: @json($calendarEvents)
    }).render();
  });
</script>
@endsection
