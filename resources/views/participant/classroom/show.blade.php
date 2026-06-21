@extends('peserta.layouts.app')

@section('title', 'Ruang Kelas: ' . $courseClass->title)

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold p-4 rounded-2xl shadow-sm text-sm">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 font-bold p-4 rounded-2xl shadow-sm text-sm">
            ❌ {{ session('error') }}
        </div>
    @endif

    {{-- UPCOMING DEADLINES ALERT --}}
    @foreach($upcomingDeadlines as $task)
        <div class="mb-6 bg-slate-50 dark:bg-zinc-900 border-l-4 border-slate-900 dark:border-zinc-500 p-4 rounded-r-xl shadow-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-slate-800 dark:text-zinc-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <p class="text-slate-800 dark:text-zinc-200 font-semibold text-sm">
                Perhatian: Tugas "{{ $task->title }}" akan berakhir pada {{ $task->due_date->format('d M, H:i') }}!
            </p>
        </div>
    @endforeach

    {{-- HERO BANNER --}}
    <div class="bg-slate-900 rounded-3xl overflow-hidden shadow-xl mb-8 relative">
        @if($courseClass->banner_path)
            <img src="{{ asset('storage/'.$courseClass->banner_path) }}" class="absolute inset-0 w-full h-full object-cover opacity-20" alt="Banner">
        @endif

        <div class="relative z-10 p-8 md:p-12">
            <a href="{{ route('participant.classes.index') }}" class="text-xs font-bold text-slate-400 hover:text-white mb-6 flex items-center gap-2 transition w-fit">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar Kelasku
            </a>
            <h1 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight mb-3">{{ $courseClass->title }}</h1>
            <p class="text-slate-400 max-w-2xl text-sm md:text-base mb-8 leading-relaxed">{{ $courseClass->description }}</p>

            <div class="flex flex-wrap gap-3 text-xs font-semibold text-slate-300">
                <div class="flex items-center gap-2 bg-white/5 px-4 py-2.5 rounded-xl backdrop-blur-md border border-white/10">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ \Carbon\Carbon::parse($courseClass->execution_date)->format('d M Y') }}
                </div>
                <div class="flex items-center gap-2 bg-white/5 px-4 py-2.5 rounded-xl backdrop-blur-md border border-white/10">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $courseClass->start_time }} - {{ $courseClass->end_time }}
                </div>
            </div>

            @if($courseClass->location_type !== 'offline' && $courseClass->zoom_link)
                <a href="{{ $courseClass->zoom_link }}" target="_blank" class="inline-flex items-center gap-2 mt-8 px-6 py-3 bg-white text-slate-900 font-bold text-sm rounded-xl hover:bg-slate-100 shadow-lg transition tracking-wide">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>
                    Masuk Ruang Virtual
                </a>
            @endif
        </div>
    </div>

    {{-- PROGRESS & GRADUATION EVALUATION --}}
    <div class="mb-8 bg-white dark:bg-zinc-900 rounded-3xl p-6 shadow-sm border border-slate-200/80 dark:border-zinc-800/80">
        <h2 class="text-base font-bold text-slate-900 dark:text-zinc-100 mb-6 flex items-center gap-2.5">
            <svg class="w-5 h-5 text-slate-700 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h2a2 2 0 002-2zm12 0V5a2 2 0 00-2-2h-2a2 2 0 00-2 2v14a2 2 0 002 2h2a2 2 0 002-2z"/></svg>
            Progress Belajarku & Kelulusan Kelas
        </h2>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Progress Bars --}}
            <div class="lg:col-span-2 space-y-5">
                {{-- Materials Progress --}}
                <div>
                    <div class="flex justify-between items-center text-xs font-semibold text-slate-600 dark:text-zinc-400 mb-1.5">
                        <span>Bahan Bacaan (Modul)</span>
                        <span>{{ $progress['materials_read'] }} / {{ $progress['materials_total'] }} ({{ $progress['materials_percent'] }}%)</span>
                    </div>
                    <div class="w-full bg-slate-100 dark:bg-zinc-800 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-slate-900 dark:bg-zinc-400 h-1.5 rounded-full transition-all duration-500" style="width: {{ $progress['materials_percent'] }}%"></div>
                    </div>
                </div>

                {{-- Assignments Progress --}}
                <div>
                    <div class="flex justify-between items-center text-xs font-semibold text-slate-600 dark:text-zinc-400 mb-1.5">
                        <span>Tugas Praktik / Karya</span>
                        <span>{{ $progress['assignments_submitted'] }} / {{ $progress['assignments_total'] }} ({{ $progress['assignments_percent'] }}%)</span>
                    </div>
                    <div class="w-full bg-slate-100 dark:bg-zinc-800 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-slate-900 dark:bg-zinc-400 h-1.5 rounded-full transition-all duration-500" style="width: {{ $progress['assignments_percent'] }}%"></div>
                    </div>
                </div>

                {{-- Quizzes Progress --}}
                <div>
                    <div class="flex justify-between items-center text-xs font-semibold text-slate-600 dark:text-zinc-400 mb-1.5">
                        <span>Ujian / Kuis Terlewati</span>
                        <span>{{ $progress['quizzes_passed'] }} / {{ $progress['quizzes_total'] }} ({{ $progress['quizzes_percent'] }}%)</span>
                    </div>
                    <div class="w-full bg-slate-100 dark:bg-zinc-800 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-slate-900 dark:bg-zinc-400 h-1.5 rounded-full transition-all duration-500" style="width: {{ $progress['quizzes_percent'] }}%"></div>
                    </div>
                </div>

                {{-- Attendance Progress --}}
                <div>
                    <div class="flex justify-between items-center text-xs font-semibold text-slate-600 dark:text-zinc-400 mb-1.5">
                        <span>Kehadiran Presensi</span>
                        <span>{{ $progress['attendance_present'] }} / {{ $progress['attendance_total'] }} ({{ $progress['attendance_percent'] }}%)</span>
                    </div>
                    <div class="w-full bg-slate-100 dark:bg-zinc-800 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-slate-900 dark:bg-zinc-400 h-1.5 rounded-full transition-all duration-500" style="width: {{ $progress['attendance_percent'] }}%"></div>
                    </div>
                </div>
            </div>

            {{-- Graduation Status Card --}}
            <div class="lg:col-span-1 p-5 rounded-2xl border border-slate-200 dark:border-zinc-800 flex flex-col justify-between bg-slate-50/50 dark:bg-zinc-900/50">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        @if($progress['is_eligible'])
                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-400 font-bold text-[10px] tracking-wide rounded-md uppercase border border-emerald-200/60 dark:border-emerald-900/30">
                                Layak Lolos
                            </span>
                        @else
                            <span class="px-2.5 py-1 bg-amber-50 text-amber-700 dark:bg-amber-950/20 dark:text-amber-400 font-bold text-[10px] tracking-wide rounded-md uppercase border border-amber-200/60 dark:border-amber-900/20">
                                Belum Memenuhi Syarat
                            </span>
                        @endif
                    </div>

                    <h4 class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 uppercase tracking-wider mt-4">Evaluasi Kelulusan</h4>
                    <p class="text-xs text-slate-600 dark:text-zinc-400 mt-1.5 leading-relaxed">
                        @if($progress['is_eligible'])
                            Selamat! Semua kriteria kelulusan (kehadiran, modul wajib, tugas, dan kuis) telah Anda penuhi di kelas ini.
                        @else
                            Beberapa kriteria kelulusan belum terpenuhi. Selesaikan seluruh aktivitas kelas untuk memenuhi syarat kelulusan.
                        @endif
                    </p>

                    @if(!$progress['is_eligible'])
                        <div class="mt-4">
                            <button onclick="document.getElementById('missing-reqs-modal').classList.remove('hidden')" class="text-xs font-semibold text-slate-900 hover:text-slate-700 dark:text-zinc-300 dark:hover:text-zinc-100 underline decoration-slate-300 dark:decoration-zinc-700 cursor-pointer flex items-center gap-1">
                                Lihat {{ count($progress['missing_requirements']) }} Syarat Tertunda
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- REVISION ALERT BANNER --}}
    @if(($progress['rejection_count'] ?? 0) > 0)
        <div class="mb-6 p-4 bg-slate-900 dark:bg-zinc-800 rounded-2xl text-white text-sm font-semibold flex items-center gap-3 shadow-sm">
            <svg class="w-5 h-5 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>Perhatian: Terdapat {{ $progress['rejection_count'] }} tugas Anda yang memerlukan revisi. Silakan cek daftar tugas di bawah.</span>
        </div>
    @endif

    {{-- MISSING REQUIREMENTS MODAL --}}
    <div id="missing-reqs-modal" class="hidden fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm transition-opacity" onclick="document.getElementById('missing-reqs-modal').classList.add('hidden')"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            <div class="inline-block align-middle bg-white dark:bg-zinc-900 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-200 dark:border-zinc-800">
                <div class="bg-slate-900 dark:bg-zinc-800 px-6 py-4 text-white">
                    <h3 class="text-xs font-bold uppercase tracking-wider">Syarat Kelulusan Belum Terpenuhi</h3>
                </div>
                <div class="px-6 py-6 space-y-4">
                    <p class="text-xs text-slate-500 dark:text-zinc-400 font-medium">Anda harus menyelesaikan poin-poin berikut untuk dinyatakan lulus kelas ini:</p>
                    <ul class="space-y-2.5 max-h-60 overflow-y-auto pr-2">
                        @foreach(($progress['missing_requirements'] ?? []) as $req)
                            <li class="flex items-start gap-2.5 text-xs text-slate-700 dark:text-zinc-300 font-medium">
                                <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                <span>{{ $req }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="px-6 py-4 bg-slate-50 dark:bg-zinc-900/50 border-t border-slate-100 dark:border-zinc-800/60 flex justify-end">
                    <button onclick="document.getElementById('missing-reqs-modal').classList.add('hidden')" class="px-4 py-2 bg-slate-900 dark:bg-zinc-800 text-white text-xs font-bold rounded-xl hover:bg-slate-800 transition">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MAIN SIDEBAR & CONTENT GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        {{-- Left Sidebar: Narasumber --}}
        <div class="md:col-span-1">
            <div class="bg-white dark:bg-zinc-900 p-5 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm">
                <h3 class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 uppercase tracking-wider mb-4">Narasumber</h3>
                @foreach($courseClass->speakers as $speaker)
                    <div class="flex items-center justify-between gap-2 mb-3 last:mb-0 p-2 rounded-xl hover:bg-slate-50 dark:hover:bg-zinc-800/50 border border-transparent hover:border-slate-200 dark:hover:border-zinc-700 transition">
                        <div class="flex items-center gap-3 cursor-pointer flex-grow min-w-0" onclick="openSpeakerModal({{ json_encode($speaker) }})">
                            <div class="w-9 h-9 rounded-full bg-slate-100 dark:bg-zinc-800 overflow-hidden shrink-0 border border-slate-200/60 dark:border-zinc-700">
                                @if($speaker->photo_path)
                                    <img src="{{ asset('storage/'.$speaker->photo_path) }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-900 dark:text-zinc-200 truncate">{{ $speaker->name }}</p>
                                <p class="text-[9px] text-slate-400 dark:text-zinc-500 font-bold uppercase">Lihat Detail</p>
                            </div>
                        </div>
                        
                        {{-- Social Media Icons --}}
                        @if($speaker->social_media && (isset($speaker->social_media['instagram']) || isset($speaker->social_media['linkedin'])))
                            <div class="flex items-center gap-1.5 shrink-0">
                                @if(!empty($speaker->social_media['instagram']))
                                    @php
                                        $igHandle = trim($speaker->social_media['instagram']);
                                        if (str_starts_with($igHandle, '@')) {
                                            $igHandle = substr($igHandle, 1);
                                        }
                                        $igUrl = str_starts_with($igHandle, 'http') ? $igHandle : 'https://instagram.com/' . $igHandle;
                                    @endphp
                                    <a href="{{ $igUrl }}" target="_blank" onclick="event.stopPropagation()" class="w-7 h-7 rounded-lg bg-pink-50 dark:bg-pink-950/30 border border-pink-100 dark:border-pink-900/30 text-pink-600 dark:text-pink-400 flex items-center justify-center hover:bg-pink-100 dark:hover:bg-pink-950/60 transition-all" title="Instagram">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                                        </svg>
                                    </a>
                                @endif
                                @if(!empty($speaker->social_media['linkedin']))
                                    @php
                                        $liUrl = trim($speaker->social_media['linkedin']);
                                        if (!str_starts_with($liUrl, 'http')) {
                                            $liUrl = 'https://linkedin.com/in/' . $liUrl;
                                        }
                                    @endphp
                                    <a href="{{ $liUrl }}" target="_blank" onclick="event.stopPropagation()" class="w-7 h-7 rounded-lg bg-blue-50 dark:bg-blue-950/30 border border-blue-100 dark:border-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center hover:bg-blue-100 dark:hover:bg-blue-950/60 transition-all" title="LinkedIn">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.779-1.75-1.75s.784-1.75 1.75-1.75 1.75.779 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Right Section: Class Modules & Items --}}
        <div class="md:col-span-3 space-y-8">
            {{-- Material Modules --}}
            <section>
                <h2 class="text-base font-bold text-slate-900 dark:text-zinc-100 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-700 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Modul Materi
                </h2>
                <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 divide-y divide-slate-100 dark:divide-zinc-800/60 shadow-sm overflow-hidden">
                    @forelse($courseClass->materials as $material)
                        @php
                            $isRead = in_array($material->id, $progress['read_material_ids'] ?? []);
                        @endphp
                        <a href="{{ route('participant.materials.show', $material->id) }}" class="block p-4 hover:bg-slate-50 dark:hover:bg-zinc-800/30 transition">
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-xs font-bold text-slate-900 dark:text-zinc-200 flex items-center gap-3">
                                    @if($isRead)
                                        <span class="w-5 h-5 flex items-center justify-center rounded-full bg-slate-100 dark:bg-zinc-800 text-slate-800 dark:text-zinc-300 text-[10px] font-bold">✓</span>
                                    @else
                                        <span class="w-5 h-5 flex items-center justify-center rounded-full bg-slate-900 dark:bg-zinc-700 text-white text-[10px] font-bold"></span>
                                    @endif

                                    <span class="{{ $isRead ? 'text-slate-400 dark:text-zinc-500 font-medium line-through decoration-slate-200 dark:decoration-zinc-800' : '' }}">
                                        {{ $material->order_number }}. {{ $material->title }}
                                    </span>

                                    @if($material->is_mandatory)
                                        <span class="px-2 py-0.5 bg-slate-100 text-slate-800 dark:bg-zinc-800 dark:text-zinc-300 text-[9px] font-bold rounded-md border border-slate-200 dark:border-zinc-700">Wajib</span>
                                    @endif
                                </span>
                                <span class="text-slate-900 dark:text-zinc-400 font-bold text-xs flex items-center gap-1 shrink-0">
                                    Pelajari
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </span>
                            </div>
                        </a>
                    @empty
                        <p class="p-4 text-xs text-slate-500 dark:text-zinc-500 italic">Belum ada materi tersedia.</p>
                    @endforelse
                </div>
            </section>

            {{-- Grid Section: Assignments & Quizzes --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Assignments Section --}}
                <section>
                    <h2 class="text-base font-bold text-slate-900 dark:text-zinc-100 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-slate-700 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Penugasan
                    </h2>
                    <div class="space-y-3">
                        @forelse($courseClass->assignments as $task)
                            <div class="bg-white dark:bg-zinc-900 p-4 rounded-2xl border border-slate-200 dark:border-zinc-800 flex flex-col justify-between shadow-sm hover:border-slate-300 dark:hover:border-zinc-700 transition">
                                <div>
                                    <h4 class="text-xs font-bold text-slate-900 dark:text-zinc-200 mb-1">{{ $task->title }}</h4>
                                    <div class="text-[10px] text-slate-400 dark:text-zinc-500 font-semibold mb-4">
                                        Tenggat: {{ \Carbon\Carbon::parse($task->due_date)->format('d M, H:i') }}
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    @php $mySubmission = $task->submissions->first(); @endphp
                                    @if($mySubmission)
                                        @if($mySubmission->status === 'graded')
                                            <span class="block w-full py-1.5 text-center bg-slate-50 text-slate-800 dark:bg-zinc-800/50 dark:text-zinc-300 text-[10px] font-bold rounded-lg border border-slate-200 dark:border-zinc-700">
                                                Dinilai: {{ $mySubmission->score }} / 100
                                            </span>
                                        @elseif($mySubmission->status === 'rejected')
                                            <span class="block w-full py-1.5 text-center bg-rose-50 text-rose-700 dark:bg-rose-950/20 dark:text-rose-400 text-[10px] font-bold rounded-lg border border-rose-200/40 dark:border-rose-900/20">
                                                Perlu Revisi
                                            </span>
                                        @else
                                            <span class="block w-full py-1.5 text-center bg-slate-50 text-slate-500 dark:bg-zinc-800/30 dark:text-zinc-400 text-[10px] font-bold rounded-lg border border-slate-100 dark:border-zinc-800">
                                                Menunggu Penilaian
                                            </span>
                                        @endif
                                    @else
                                        @if($task->is_overdue)
                                            <span class="block w-full py-1.5 text-center bg-amber-50 text-amber-700 dark:bg-amber-950/20 dark:text-amber-400 text-[10px] font-bold rounded-lg border border-amber-200/40 dark:border-amber-900/20">
                                                Terlewat (Tenggat Habis)
                                            </span>
                                        @else
                                            <span class="block w-full py-1.5 text-center bg-slate-50 text-slate-500 dark:bg-zinc-800/30 dark:text-zinc-400 text-[10px] font-bold rounded-lg border border-slate-100 dark:border-zinc-800">
                                                Belum Dikumpulkan
                                            </span>
                                        @endif
                                    @endif

                                    <a href="{{ route('participant.assignments.show', $task->id) }}" class="block px-4 py-2 bg-slate-900 dark:bg-zinc-800 hover:bg-slate-800 text-white text-xs font-bold rounded-xl text-center transition">
                                        Buka Tugas
                                    </a>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 dark:text-zinc-500 italic">Tidak ada tugas saat ini.</p>
                        @endforelse
                    </div>
                </section>

                {{-- Quizzes Section --}}
                <section>
                    <h2 class="text-base font-bold text-slate-900 dark:text-zinc-100 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-slate-700 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Ujian / Kuis
                    </h2>
                    <div class="space-y-3">
                        @forelse($courseClass->quizzes as $quiz)
                            <div class="bg-white dark:bg-zinc-900 p-4 rounded-2xl border border-slate-200 dark:border-zinc-800 flex flex-col justify-between shadow-sm hover:border-slate-300 dark:hover:border-zinc-700 transition">
                                <div>
                                    <h4 class="text-xs font-bold text-slate-900 dark:text-zinc-200 mb-1">{{ $quiz->title }}</h4>
                                    <div class="text-[10px] text-slate-400 dark:text-zinc-500 font-semibold mb-4 flex flex-wrap gap-x-3 gap-y-1">
                                        <span>Durasi: {{ $quiz->duration_minutes }} Menit</span>
                                        @if($quiz->passing_grade)
                                            <span class="text-slate-600 dark:text-zinc-400">KKM: {{ $quiz->passing_grade }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    @php
                                        $bestAttempt = $quiz->attempts->sortByDesc('total_score')->first();
                                        $attemptsCount = $quiz->attempts->count();
                                    @endphp
                                    @if($bestAttempt)
                                        <div class="text-[10px] font-bold text-center">
                                            @if($bestAttempt->status === 'passed')
                                                <span class="block py-1.5 bg-slate-50 text-slate-800 dark:bg-zinc-800/50 dark:text-zinc-300 rounded-lg border border-slate-200 dark:border-zinc-700">
                                                    LULUS (Skor: {{ $bestAttempt->total_score }})
                                                </span>
                                            @elseif($bestAttempt->status === 'failed')
                                                <span class="block py-1.5 bg-amber-50 text-amber-700 dark:bg-amber-950/20 dark:text-amber-400 rounded-lg border border-amber-200/40 dark:border-amber-900/20">
                                                    GAGAL (Skor: {{ $bestAttempt->total_score }})
                                                </span>
                                            @elseif($bestAttempt->status === 'needs_grading')
                                                <span class="block py-1.5 bg-slate-50 text-slate-500 rounded-lg border border-slate-100">
                                                    Menunggu Penilaian Esai
                                                </span>
                                            @else
                                                <span class="block py-1.5 bg-slate-50 text-slate-700 rounded-lg border border-slate-200">
                                                    Selesai (Skor: {{ $bestAttempt->total_score }})
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="block w-full py-1.5 text-center bg-slate-50 text-slate-500 dark:bg-zinc-800/30 dark:text-zinc-400 text-[10px] font-bold rounded-lg border border-slate-100 dark:border-zinc-800">
                                            Belum Dikerjakan
                                        </span>
                                    @endif

                                    <a href="{{ route('participant.quizzes.show', $quiz->id) }}" class="block px-4 py-2 bg-slate-900 dark:bg-zinc-800 hover:bg-slate-800 text-white text-xs font-bold rounded-xl text-center transition">
                                        Buka Ujian
                                    </a>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 dark:text-zinc-500 italic">Tidak ada ujian saat ini.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            {{-- Grid Section: Resources & Attendance --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t border-slate-200 dark:border-zinc-800/80">
                {{-- Bundle Resources Section --}}
                <section>
                    <h2 class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 uppercase tracking-wider mb-4">Resource Tambahan</h2>
                    @forelse($courseClass->resources as $res)
                        <div class="bg-white dark:bg-zinc-900 p-4 border border-slate-200 dark:border-zinc-800 rounded-2xl mb-3 shadow-sm last:mb-0">
                            <h4 class="text-xs font-bold text-slate-900 dark:text-zinc-200 mb-1">{{ $res->title }}</h4>
                            @if($res->description)
                                <p class="text-[11px] text-slate-500 dark:text-zinc-500 mb-3">{{ $res->description }}</p>
                            @endif
                            <div class="space-y-2">
                                @foreach($res->items as $item)
                                    <div class="flex items-center justify-between text-xs bg-slate-50 dark:bg-zinc-950 p-2 rounded-xl border border-slate-100 dark:border-zinc-800/60">
                                        <span class="font-medium text-slate-700 dark:text-zinc-300 text-[11px] truncate max-w-[150px] flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5l1.5-1.5m5-5l1.5-1.5a4 4 0 00-5.656-5l-4 4a4 4 0 005.656 5l1.122-1.122"/></svg>
                                            {{ $item['name'] }}
                                        </span>
                                        @if($item['type'] === 'file')
                                            <a href="{{ asset('storage/' . $item['file_path']) }}" target="_blank" class="px-2.5 py-1 bg-slate-900 hover:bg-slate-800 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-white font-bold rounded-lg transition text-[10px]">
                                                Unduh
                                            </a>
                                        @else
                                            <a href="{{ $item['url'] }}" target="_blank" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-slate-800 dark:text-zinc-300 font-bold rounded-lg transition text-[10px]">
                                                Buka
                                            </a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 dark:text-zinc-500 italic">Belum ada resource bundle.</p>
                    @endforelse
                </section>

                {{-- Attendance Section --}}
                <section>
                    <h2 class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 uppercase tracking-wider mb-4">Presensi Kehadiran</h2>

                    @foreach($courseClass->attendances as $att)
                        @php
                            $now = now();
                            $isOpen = $att->is_open;
                            $isUpcoming = $now->lessThan($att->open_time);
                            $isExpired = $now->greaterThan($att->close_time);
                        @endphp
                        <div class="bg-white dark:bg-zinc-900 p-4 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm mb-3 last:mb-0">
                            <div class="flex flex-col gap-3">
                                <div>
                                    <h3 class="font-bold text-xs text-slate-900 dark:text-zinc-200">{{ $att->title }}</h3>
                                    <p class="text-[10px] text-slate-400 dark:text-zinc-500 mt-0.5">
                                        Buka: {{ \Carbon\Carbon::parse($att->open_time)->format('d M, H:i') }} WIB ({{ $att->duration_minutes }} Min)
                                    </p>
                                </div>

                                {{-- Attendance Status logic --}}
                                @if($att->records->isNotEmpty())
                                    <span class="w-full py-1.5 text-center bg-slate-50 text-slate-700 dark:bg-zinc-800/40 dark:text-zinc-400 text-[10px] font-bold rounded-lg border border-slate-200 dark:border-zinc-800">
                                        Sudah Hadir
                                    </span>
                                @else
                                    @if($isUpcoming)
                                        <span class="w-full py-1.5 text-center bg-slate-50 text-slate-400 text-[10px] font-bold rounded-lg border border-slate-100">
                                            Belum Dibuka
                                        </span>
                                    @elseif($isExpired)
                                        <span class="w-full py-1.5 text-center bg-amber-50 text-amber-700 text-[10px] font-bold rounded-lg border border-amber-200/30">
                                            Terlewat
                                        </span>
                                    @else
                                        {{-- Active Session Logic --}}
                                        @if($att->type === 'form' || ($att->type === 'token' && is_array($att->form_schema) && count($att->form_schema) > 0))
                                            <a href="{{ route('participant.attendances.showForm', $att->id) }}" class="block w-full py-2 text-center bg-slate-900 hover:bg-slate-800 text-white text-[10px] font-bold rounded-lg transition-all">
                                                Isi Formulir
                                            </a>
                                        @elseif($att->type === 'token')
                                            <form action="{{ route('participant.attendances.submit', $att->id) }}" method="POST" class="flex gap-2">
                                                @csrf
                                                <input type="text" name="token" placeholder="Input Token" class="border border-slate-200 dark:border-zinc-800 dark:bg-zinc-950 rounded-lg px-2.5 text-xs w-full focus:outline-none focus:border-slate-400 text-center" required>
                                                <button type="submit" class="px-4 py-2 bg-slate-900 dark:bg-zinc-800 text-white text-[10px] font-bold rounded-lg shrink-0">
                                                    Kirim
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('participant.attendances.submit', $att->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="w-full py-2 bg-slate-900 dark:bg-zinc-800 hover:bg-slate-800 text-white text-[10px] font-bold rounded-lg transition-all">
                                                    Konfirmasi Kehadiran
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endforeach
                </section>
            </div>
        </div>
            </div>
        </div>
    </div>
</div>

{{-- SPEAKER DETAIL MODAL --}}
<div id="speaker-detail-modal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm transition-opacity" onclick="closeSpeakerModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block align-middle bg-white dark:bg-zinc-900 rounded-3xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-200 dark:border-zinc-800">
            <div class="bg-slate-900 dark:bg-zinc-800 px-6 py-5 text-white flex items-center justify-between">
                <h3 class="text-xs font-bold uppercase tracking-wider">Detail Narasumber</h3>
                <button onclick="closeSpeakerModal()" class="text-slate-400 hover:text-white transition font-black text-lg">&times;</button>
            </div>
            <div class="px-6 py-6 flex flex-col items-center text-center">
                <div id="speaker-photo-container" class="w-24 h-24 rounded-full bg-slate-100 dark:bg-zinc-800 overflow-hidden border border-slate-200 dark:border-zinc-700 mb-4 shadow-sm flex items-center justify-center">
                    <img id="speaker-photo" src="" class="w-full h-full object-cover hidden">
                    <svg id="speaker-default-avatar" class="w-12 h-12 text-slate-300 dark:text-zinc-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <h4 id="speaker-name" class="text-base font-extrabold text-slate-900 dark:text-zinc-100"></h4>
                <div class="w-full border-t border-slate-150 dark:border-zinc-800/60 my-4"></div>
                <p class="text-[10px] text-slate-400 dark:text-zinc-500 uppercase tracking-wider font-bold mb-1.5 self-start text-left">Biografi</p>
                <div id="speaker-bio" class="text-xs text-slate-655 dark:text-zinc-300 leading-relaxed text-left w-full whitespace-pre-line bg-slate-50 dark:bg-zinc-900/40 p-4 rounded-xl border border-slate-200/40 dark:border-zinc-800"></div>
                
                <div id="speaker-socials-section" class="w-full mt-4 hidden">
                    <p class="text-[10px] text-slate-400 dark:text-zinc-500 uppercase tracking-wider font-bold mb-1.5 self-start text-left">Media Sosial</p>
                    <div id="speaker-socials" class="flex flex-wrap gap-2 self-start"></div>
                </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 dark:bg-zinc-900/50 border-t border-slate-100 dark:border-zinc-800/60 flex justify-end">
                <button onclick="closeSpeakerModal()" class="px-4 py-2 bg-slate-900 dark:bg-zinc-800 text-white text-xs font-bold rounded-xl hover:bg-slate-800 transition">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function openSpeakerModal(speaker) {
        document.getElementById('speaker-name').innerText = speaker.name;
        
        const photoEl = document.getElementById('speaker-photo');
        const defaultAvatarEl = document.getElementById('speaker-default-avatar');
        if (speaker.photo_path) {
            photoEl.src = "{{ asset('storage') }}/" + speaker.photo_path;
            photoEl.classList.remove('hidden');
            defaultAvatarEl.classList.add('hidden');
        } else {
            photoEl.classList.add('hidden');
            defaultAvatarEl.classList.remove('hidden');
        }

        document.getElementById('speaker-bio').innerText = speaker.bio || 'Tidak ada biografi tersedia.';

        const socialsSection = document.getElementById('speaker-socials-section');
        const socialsContainer = document.getElementById('speaker-socials');
        socialsContainer.innerHTML = '';
        
        if (speaker.social_media && Object.keys(speaker.social_media).length > 0) {
            let hasSocial = false;
            for (let [platform, handle] of Object.entries(speaker.social_media)) {
                if (handle) {
                    handle = handle.trim();
                    hasSocial = true;
                    
                    const link = document.createElement('a');
                    link.target = '_blank';
                    
                    let url = '';
                    let svg = '';
                    let colorClasses = '';
                    let platformName = '';

                    if (platform === 'instagram') {
                        let cleanHandle = handle;
                        if (cleanHandle.startsWith('@')) {
                            cleanHandle = cleanHandle.substring(1);
                        }
                        url = cleanHandle.startsWith('http') ? cleanHandle : 'https://instagram.com/' + cleanHandle;
                        svg = `<svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>`;
                        colorClasses = 'bg-pink-50 dark:bg-pink-950/30 border-pink-100 dark:border-pink-900/30 text-pink-600 dark:text-pink-400 hover:bg-pink-100 dark:hover:bg-pink-950/60';
                        platformName = 'Instagram';
                    } else if (platform === 'linkedin') {
                        url = handle.startsWith('http') ? handle : 'https://linkedin.com/in/' + handle;
                        svg = `<svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.779-1.75-1.75s.784-1.75 1.75-1.75 1.75.779 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>`;
                        colorClasses = 'bg-blue-50 dark:bg-blue-950/30 border-blue-100 dark:border-blue-900/30 text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-950/60';
                        platformName = 'LinkedIn';
                    } else {
                        url = handle;
                        svg = `🔗`;
                        colorClasses = 'bg-zinc-50 dark:bg-zinc-950/30 border-zinc-150 dark:border-zinc-850 text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-900/50';
                        platformName = platform;
                    }

                    link.href = url;
                    link.className = `inline-flex items-center gap-2 px-3 py-1.5 rounded-xl text-[10px] font-extrabold uppercase tracking-wider transition-all border ${colorClasses}`;
                    link.innerHTML = `${svg} <span>${platformName}</span>`;
                    socialsContainer.appendChild(link);
                }
            }
            if (hasSocial) {
                socialsSection.classList.remove('hidden');
            } else {
                socialsSection.classList.add('hidden');
            }
        } else {
            socialsSection.classList.add('hidden');
        }

        document.getElementById('speaker-detail-modal').classList.remove('hidden');
    }

    function closeSpeakerModal() {
        document.getElementById('speaker-detail-modal').classList.add('hidden');
    }
</script>
@endsection
