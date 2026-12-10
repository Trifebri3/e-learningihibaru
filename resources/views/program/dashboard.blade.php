@extends('peserta.layouts.app')

@section('title', $program['program_name'] . ' - LMS')

@section('content')

@php
    $bannerUrls = !empty($program['banner_path'])
        ? \App\Services\ImageOptimizationService::resolveMasterStorageUrls($program['banner_path'])
        : ['desktop' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1200&q=80&fm=webp', 'mobile' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=768&q=80&fm=webp'];
    $bannerUrl = $bannerUrls['desktop'];
    $bannerMobileUrl = $bannerUrls['mobile'];
    $avatarColorHex = ltrim(($activeProgramTheme['hex'] ?? '#059669'), '#');
    $avatarBgHex = ltrim(($activeProgramTheme['shades']['50'] ?? '#f4f7f4'), '#');
    $logoUrl = !empty($program['logo_path']) ? 'https://program.instituthijauindonesia.or.id/storage/' . ltrim($program['logo_path'], '/') : 'https://ui-avatars.com/api/?name='.urlencode($program['program_name']).'&background='.$avatarBgHex.'&color='.$avatarColorHex.'&size=200&bold=true';
@endphp

<div class="max-w-7xl mx-auto pb-12 px-4 sm:px-6">

    <div class="relative bg-white dark:bg-zinc-900 shadow-xl rounded-2xl overflow-hidden mt-6 border border-emerald-100/60 dark:border-zinc-800">
        <div class="h-56 w-full bg-zinc-800 relative" style="aspect-ratio: 3 / 1;">
            <x-responsive-banner
                :src="$bannerUrl"
                :mobileSrc="$bannerMobileUrl"
                :alt="'Banner ' . $program['program_name']"
                :width="1200"
                :height="400"
                sizes="(max-width: 768px) 100vw, 1200px"
                :priority="true"
                imgClass="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-zinc-950/60 to-transparent"></div>
        </div>
        
        <div class="relative px-6 pb-6 pt-2 flex flex-col md:flex-row items-center md:items-end -mt-12 gap-6 text-center md:text-left">
            <div class="h-32 w-32 rounded-2xl bg-white dark:bg-zinc-800 p-2 shadow-2xl border border-emerald-100 dark:border-zinc-700 flex-shrink-0 z-10">
                <img src="{{ $logoUrl }}" class="w-full h-full object-cover rounded-xl" alt="Logo">
            </div>
            
            <div class="flex-1 z-10 md:mb-2 w-full">
                <span class="inline-block px-3 py-1 mb-2 rounded-md text-[10px] font-black uppercase tracking-widest bg-emerald-600 text-white shadow-lg">
                    Kelas Aktif
                </span>
                <h1 class="text-2xl md:text-3xl font-black text-zinc-900 dark:text-white uppercase tracking-tight break-words">
                    {{ $program['program_name'] }}
                </h1>
            </div>
            
            <div class="z-10 md:mb-2 w-full md:w-auto">
                @if($programStatus && $programStatus->status === 'deactivated')
                    <button disabled class="w-full md:w-auto px-8 py-3 bg-zinc-200 dark:bg-zinc-800 text-zinc-400 dark:text-zinc-600 font-black text-xs uppercase tracking-widest rounded-xl cursor-not-allowed shadow-sm border border-zinc-300 dark:border-zinc-700">
                        Akses Terbatas
                    </button>
                @else
                    <button class="w-full md:w-auto px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs uppercase tracking-widest rounded-xl transition-all shadow-md">
                        Lanjut Belajar
                    </button>
                @endif
            </div>
        </div>
    </div>

    @if($programStatus && $programStatus->status === 'deactivated')
        <div class="mt-6 p-5 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900/50 rounded-2xl flex items-start gap-4 shadow-sm">
            <svg class="w-5 h-5 text-red-600 dark:text-red-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div>
                <h3 class="text-sm font-black text-red-800 dark:text-red-400 uppercase tracking-wider">Akses Belajar Dinonaktifkan</h3>
                <p class="text-xs font-semibold text-red-700 dark:text-zinc-300 mt-1 leading-relaxed">
                    Akses Anda untuk mengikuti kelas selanjutnya pada program ini telah dinonaktifkan oleh Administrator. Anda tetap dapat mengakses materi pada kelas yang sudah diselesaikan sebelum tanggal penonaktifan.
                </p>
                <div class="mt-2 text-xs font-bold text-red-900 dark:text-red-300 bg-red-100 dark:bg-red-950/50 px-3 py-1.5 rounded-lg inline-block">
                    <strong>Alasan Penonaktifan:</strong> "{{ $programStatus->reason ?? 'Tidak memenuhi syarat kelulusan minimum.' }}"
                </div>
            </div>
        </div>
    @endif

    <section class="mt-8 space-y-4">
        <div class="flex items-center justify-between border-b border-zinc-200 dark:border-zinc-800 pb-3">
            <div>
                <h2 class="text-lg md:text-xl font-black text-zinc-900 dark:text-zinc-100 tracking-tight flex items-center gap-2">
                    <span class="flex h-3 w-3 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-rose-500"></span>
                    </span>
                    Tenggat Waktu Dekat
                </h2>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Tugas, kuis, dan presensi mendesak dari program ini yang membutuhkan tindakan Anda.</p>
            </div>
        </div>

        @if($deadlines->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($deadlines as $deadline)
                    @php
                        $diff = now()->diffInSeconds($deadline['due_date'], false);
                        if ($diff < 0) {
                            $timeLeft = 'Terlewat';
                            $badgeClass = 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-400 border border-rose-200 dark:border-rose-900';
                        } elseif ($diff < 3600) {
                            $timeLeft = round($diff / 60) . ' menit lagi';
                            $badgeClass = 'bg-rose-500 text-white border border-rose-600 animate-pulse';
                        } elseif ($diff < 86400) {
                            $timeLeft = round($diff / 3600) . ' jam lagi';
                            $badgeClass = 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-400 border border-amber-200 dark:border-amber-900';
                        } else {
                            $timeLeft = round($diff / 86400) . ' hari lagi';
                            $badgeClass = 'bg-zinc-100 text-zinc-800 dark:bg-zinc-800 dark:text-zinc-300 border border-zinc-200 dark:border-zinc-700';
                        }
                    @endphp
                    <div class="group relative bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 p-5 flex flex-col justify-between hover:shadow-lg transition-all duration-300">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 text-[9px] font-black uppercase rounded-md tracking-wider
                                    @if($deadline['type'] === 'assignment') bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-400 @elseif($deadline['type'] === 'quiz') bg-purple-100 text-purple-800 dark:bg-purple-950 dark:text-purple-400 @else bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-400 @endif">
                                    {{ $deadline['type_label'] }}
                                </span>
                                <span class="px-2 py-0.5 text-[9px] font-bold rounded {{ $badgeClass }}">
                                    {{ $timeLeft }}
                                </span>
                            </div>

                            <div>
                                <h3 class="text-sm md:text-base font-extrabold text-zinc-900 dark:text-zinc-100 leading-snug line-clamp-2">
                                    {{ $deadline['title'] }}
                                </h3>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 font-medium mt-1">
                                    {{ $deadline['class_title'] }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-zinc-100 dark:border-zinc-800/80 pt-3 gap-4">
                            <div class="text-[11px] text-zinc-500 dark:text-zinc-400">
                                Batas: <span class="font-bold text-zinc-700 dark:text-zinc-300">{{ $deadline['due_date']->format('d M, H:i') }} WIB</span>
                            </div>
                            <a href="{{ $deadline['url'] }}" class="flex items-center gap-1 px-3 py-1.5 rounded-lg bg-zinc-900 dark:bg-zinc-800 text-white text-[10px] font-black uppercase tracking-wider hover:bg-emerald-600 dark:hover:bg-emerald-700 transition">
                                Selesaikan
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-emerald-50 dark:bg-zinc-900/40 border border-emerald-100 dark:border-emerald-900/40 p-4 rounded-2xl flex items-center gap-3">
                <img src="{{ asset('images/icons/success.webp') }}" alt="Semua Tugas Beres" width="48" height="48" decoding="async" loading="lazy" class="w-12 h-12 shrink-0 object-contain">
                <div>
                    <h4 class="text-xs md:text-sm font-black text-emerald-950 dark:text-emerald-400">Semua Tugas Beres!</h4>
                    <p class="text-xs text-emerald-850 dark:text-zinc-400 mt-0.5">Bagus sekali! Tidak ada tugas, kuis, atau presensi mepet yang perlu Anda selesaikan untuk saat ini.</p>
                </div>
            </div>
        @endif
    </section>

    <section class="mt-8 space-y-4">
        <div class="flex items-center justify-between border-b border-zinc-200 dark:border-zinc-800 pb-3">
            <div>
                <h2 class="text-lg md:text-xl font-black text-zinc-900 dark:text-zinc-100 tracking-tight flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Kelas Akan Datang
                </h2>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Jadwal sesi belajar terdekat pada program ini.</p>
            </div>
        </div>

        @if($upcomingClasses->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($upcomingClasses as $class)
                    @php
                        $classStart = \Carbon\Carbon::parse($class->execution_date->format('Y-m-d') . ' ' . $class->start_time);
                        $isToday = $class->execution_date->isToday();
                        $isTomorrow = $class->execution_date->isTomorrow();
                        
                        if ($isToday) {
                            $dayBadge = 'Hari Ini';
                            $dayBadgeClass = 'bg-emerald-600 text-white animate-pulse';
                        } elseif ($isTomorrow) {
                            $dayBadge = 'Besok';
                            $dayBadgeClass = 'bg-amber-500 text-white';
                        } else {
                            $dayBadge = $class->execution_date->format('d M Y');
                            $dayBadgeClass = 'bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 border border-zinc-200 dark:border-zinc-700';
                        }
                    @endphp
                    <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 p-5 flex flex-col justify-between hover:shadow-lg transition-all duration-300">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-2.5 py-0.5 text-[9px] font-black uppercase rounded {{ $dayBadgeClass }}">
                                    {{ $dayBadge }}
                                </span>
                                <span class="text-[9px] font-black uppercase text-blue-600 dark:text-emerald-400 bg-blue-50 dark:bg-zinc-800/60 px-2 py-0.5 rounded border border-blue-100 dark:border-zinc-700">
                                    {{ $class->location_type }}
                                </span>
                            </div>

                            <h3 class="text-sm md:text-base font-extrabold text-zinc-900 dark:text-zinc-100 leading-snug line-clamp-2">
                                {{ $class->title }}
                            </h3>
                        </div>

                        <div class="mt-4 border-t border-zinc-100 dark:border-zinc-800 pt-3">
                            <div class="flex items-center justify-between text-[11px] text-zinc-500 dark:text-zinc-400 font-bold mb-3">
                                <div class="flex items-center gap-1">
                                    <span>Jadwal:</span>
                                    <span class="text-zinc-700 dark:text-zinc-300">{{ substr($class->start_time, 0, 5) }} - {{ substr($class->end_time, 0, 5) }} WIB</span>
                                </div>
                            </div>
                            <a href="{{ route('participant.classes.show', $class->id) }}" class="block text-center w-full bg-zinc-900 dark:bg-zinc-800 text-white text-[10px] font-black py-2.5 rounded-xl hover:bg-emerald-600 dark:hover:bg-emerald-700 transition">
                                LIHAT KELAS
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-zinc-50 dark:bg-zinc-900/40 border border-zinc-200 dark:border-zinc-800 p-4 rounded-2xl flex items-center gap-3">
                <div>
                    <h4 class="text-xs md:text-sm font-black text-zinc-800 dark:text-zinc-300">Tidak Ada Kelas Dekat</h4>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Belum ada jadwal kelas terdekat yang terdaftar untuk Anda.</p>
                </div>
            </div>
        @endif
    </section>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white dark:bg-zinc-900 p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 shadow-sm">
                <h3 class="text-xs font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-wider mb-4 border-b dark:border-zinc-800 pb-2">Tentang Program</h3>
                <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">{{ $program['program_description'] }}</p>
            </div>

            @if(isset($programResources) && $programResources->isNotEmpty())
                <div class="bg-white dark:bg-zinc-900 p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 shadow-sm">
                    <h3 class="text-xs font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-wider mb-3 border-b dark:border-zinc-800 pb-2 flex items-center gap-1.5">
                        <span>🔗</span> Resources Program
                    </h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-4 leading-relaxed font-semibold">
                        Akses file panduan, tautan penting, atau referensi belajar program yang disiapkan admin.
                    </p>
                    <div class="flex flex-col gap-2">
                        @foreach($programResources as $res)
                            @if(is_array($res->items))
                                @foreach($res->items as $item)
                                    @if($item['type'] === 'file')
                                        <button onclick="openResourceEmbed('{{ e($item['name']) }}', '{{ asset('storage/' . $item['file_path']) }}', 'file')" 
                                                class="w-full flex items-center justify-between gap-3 px-4 py-3 bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/20 dark:hover:bg-rose-900/30 border border-rose-100 dark:border-rose-900/50 rounded-xl text-left text-xs font-bold text-rose-700 dark:text-rose-400 transition transform active:scale-[0.99]">
                                            <span class="truncate pr-2 flex items-center gap-2">
                                                <span>📄</span>
                                                {{ $item['name'] }}
                                            </span>
                                            <span class="text-[10px] font-black text-rose-500">BUKA</span>
                                        </button>
                                    @else
                                        <button onclick="openResourceEmbed('{{ e($item['name']) }}', '{{ $item['url'] }}', 'link')"
                                                class="w-full flex items-center justify-between gap-3 px-4 py-3 bg-blue-50 hover:bg-blue-100 dark:bg-blue-950/20 dark:hover:bg-blue-900/30 border border-blue-100 dark:border-blue-900/50 rounded-xl text-left text-xs font-bold text-blue-700 dark:text-blue-400 transition transform active:scale-[0.99]">
                                            <span class="truncate pr-2 flex items-center gap-2">
                                                <span>🔗</span>
                                                {{ $item['name'] }}
                                            </span>
                                            <span class="text-[10px] font-black text-blue-500">BUKA</span>
                                        </button>
                                    @endif
                                @endforeach
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="bg-white dark:bg-zinc-900 p-6 rounded-2xl border border-zinc-200 dark:border-zinc-800 shadow-sm">
                <h3 class="text-xs font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-wider mb-3 border-b dark:border-zinc-800 pb-2">Hasil Belajar</h3>
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-4 leading-relaxed font-semibold">
                    Pantau akumulasi progres belajar, kehadiran sesi, pengerjaan tugas, kelulusan kuis, dan E-Raport lengkap Anda di sini.
                </p>
                <a href="{{ route('participant.programs.report', $program['program_id']) }}" 
                   class="block text-center w-full bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs uppercase tracking-widest py-3.5 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                    LIHAT E-RAPORT
                </a>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-wide">Jadwal Kelas</h2>
                <span class="text-xs font-bold text-zinc-400 dark:text-zinc-500">{{ $courseClasses->count() }} Kelas Ditemukan</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($courseClasses as $class)
                    @php
                        $classProgress = $class->getUserProgress(session('user')['id'] ?? null, $prefetchedData ?? null);
                        
                        $isClassBlocked = false;
                        if ($programStatus && $programStatus->status === 'deactivated') {
                            if ($class->execution_date->startOfDay()->greaterThanOrEqualTo($programStatus->deactivated_at->startOfDay())) {
                                $isClassBlocked = true;
                            }
                        }
                    @endphp
                    <div class="bg-white dark:bg-zinc-900 rounded-2xl border {{ $isClassBlocked ? 'border-zinc-200 dark:border-zinc-800 opacity-50' : 'border-zinc-200 dark:border-zinc-800 hover:border-emerald-500 dark:hover:border-emerald-500' }} shadow-sm overflow-hidden transition-all group">
                        <div class="h-40 bg-zinc-900 overflow-hidden relative" style="aspect-ratio: 16 / 9;">
                            @if($class->banner_path)
                                <x-responsive-banner
                                    :path="$class->banner_path"
                                    :alt="$class->title"
                                    :width="1200"
                                    :height="675"
                                    sizes="(max-width: 768px) 100vw, 400px"
                                    imgClass="w-full h-full object-cover {{ $isClassBlocked ? '' : 'group-hover:scale-105' }} transition duration-500" />
                            @endif
                            
                            <div class="absolute top-3 right-3 z-10 flex gap-1.5">
                                @if($isClassBlocked)
                                    <span class="px-2.5 py-1 bg-red-600 text-white font-black text-[9px] uppercase tracking-wider rounded-lg shadow-md">
                                        TERKUNCI
                                    </span>
                                @else
                                    @if($classProgress['is_eligible'])
                                        <span class="px-2.5 py-1 bg-emerald-600 text-white font-black text-[9px] uppercase tracking-wider rounded-lg shadow-md">
                                            LULUS
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 bg-amber-500 text-white font-black text-[9px] uppercase tracking-wider rounded-lg shadow-md">
                                            PROSES
                                        </span>
                                    @endif
                                @endif
                            </div>
                        </div>
                        
                        <div class="p-5">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-[9px] font-black uppercase text-blue-600 dark:text-emerald-400 bg-blue-50 dark:bg-zinc-800 px-2 py-0.5 rounded">{{ $class->location_type }}</span>
                                <span class="text-[9px] font-black uppercase {{ $class->status == 'Sedang Berlangsung' ? 'text-emerald-600' : 'text-zinc-400 dark:text-zinc-500' }}">{{ $class->status }}</span>
                            </div>
                            <h3 class="text-md font-extrabold text-zinc-900 dark:text-zinc-100 mb-1 leading-snug line-clamp-2">{{ $class->title }}</h3>
                            <p class="text-[11px] text-zinc-500 dark:text-zinc-400 font-bold mb-3">{{ $class->execution_date->format('d M Y') }} • {{ substr($class->start_time, 0, 5) }} WIB</p>
                                                        <div class="mb-4 space-y-1.5 border-t border-zinc-100 dark:border-zinc-800 pt-3">
                                <div class="flex justify-between text-[10px] text-zinc-500 dark:text-zinc-400 font-bold">
                                    <span>Progress Pengerjaan</span>
                                    <span class="text-zinc-700 dark:text-zinc-300">{{ $classProgress['materials_percent'] }}%</span>
                                </div>
                                <div class="w-full bg-zinc-100 dark:bg-zinc-800 rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-emerald-600 h-1.5 rounded-full" style="width: {{ $classProgress['materials_percent'] }}%"></div>
                                </div>
                            </div>

                            @if(!$isClassBlocked && $class->resources->isNotEmpty())
                                <div class="mb-4 pt-3 border-t border-zinc-100 dark:border-zinc-800 space-y-2">
                                    <span class="text-[10px] font-black uppercase tracking-wider text-zinc-400 dark:text-zinc-500 block mb-1">Resources Kelas</span>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($class->resources as $res)
                                            @if(is_array($res->items))
                                                @foreach($res->items as $item)
                                                    @if($item['type'] === 'file')
                                                        <button onclick="openResourceEmbed('{{ e($item['name']) }}', '{{ asset('storage/' . $item['file_path']) }}', 'file')" 
                                                                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 border border-rose-200 dark:bg-rose-950/30 dark:hover:bg-rose-900/40 dark:border-rose-900/50 dark:text-rose-400 text-rose-700 rounded-lg text-[10px] font-extrabold transition duration-200 transform active:scale-95">
                                                            <svg class="w-3.5 h-3.5 text-rose-505" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                                            </svg>
                                                            {{ $item['name'] }}
                                                        </button>
                                                    @else
                                                        <button onclick="openResourceEmbed('{{ e($item['name']) }}', '{{ $item['url'] }}', 'link')"
                                                                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-blue-50 hover:bg-blue-100 border border-blue-200 dark:bg-blue-950/30 dark:hover:bg-blue-900/40 dark:border-blue-900/50 dark:text-blue-400 text-blue-700 rounded-lg text-[10px] font-extrabold transition duration-200 transform active:scale-95">
                                                            <svg class="w-3.5 h-3.5 text-blue-505" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244"/>
                                                            </svg>
                                                            {{ $item['name'] }}
                                                        </button>
                                                    @endif
                                                @endforeach
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($isClassBlocked)
                                <button disabled class="block text-center w-full bg-zinc-200 dark:bg-zinc-800 text-zinc-400 dark:text-zinc-600 text-[10px] font-black py-3 rounded-xl cursor-not-allowed">AKSES DITUTUP</button>
                            @else
                                <a href="{{ route('participant.classes.show', $class->id) }}" class="block text-center w-full bg-zinc-900 dark:bg-zinc-800 text-white text-[10px] font-black py-3 rounded-xl hover:bg-emerald-600 dark:hover:bg-emerald-700 transition">DETAIL KELAS</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full p-12 text-center border-2 border-dashed border-zinc-200 dark:border-zinc-800 rounded-2xl text-zinc-400 dark:text-zinc-500 font-bold">
                        Belum ada kelas yang tersedia.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<section class="lms-support-section">
    <div class="lms-support-header">
        <h2 class="lms-support-title">
            <svg class="lms-support-title-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            Pusat Bantuan & Layanan
        </h2>
        <p class="lms-support-subtitle">Punya pertanyaan atau kendala? Hubungi tim kami melalui saluran di bawah ini.</p>
    </div>

    <div class="lms-support-grid">
        <div class="lms-support-card">
            <div class="lms-support-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h3 class="lms-support-label">Seputar Program & IHI</h3>
            <p class="lms-support-text">Pertanyaan administrasi umum, informasi pendaftaran kelas, sertifikat, atau kemitraan dengan Institut Hijau Indonesia.</p>
            <a href="mailto:instituthijauindonesiaIHI@gmail.com" class="lms-support-link">instituthijauindonesiaIHI@gmail.com</a>
        </div>

        <div class="lms-support-card it-combined-card">
            <div class="lms-support-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div class="badge-urgent-tag">Respons Cepat</div>
            <h3 class="lms-support-label">Kendala IT & Layanan Sistem</h3>
            <p class="lms-support-text">Mengalami masalah teknis? Anda bisa kirim email atau pilih salah satu opsi tombol WhatsApp di bawah ini.</p>
            
            <div class="it-action-group">
                <a href="mailto:it.support@instituthijauindonesia.or.id" class="lms-support-link">it.support@instituthijauindonesia.or.id</a>
                
                <div class="wa-options-container">
                    <span class="wa-options-title">Hubungi via WhatsApp sesuai kendala:</span>
                    
                    <a href="https://wa.me/6285862319524?text=Halo%20Tim%20IT%20Support%20Institut%20Hijau%20Indonesia%2C%20saya%20mengalami%20*KENDALA%20AKUN*%20(seperti%20masalah%20login%2Fpassword)%20pada%20sistem%20LMS.%20Mohon%20bantuannya." target="_blank" class="wa-option-btn">
                        <svg class="wa-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.003 5.324 5.328 0 11.896 0c3.181.001 6.171 1.242 8.421 3.496 2.249 2.254 3.487 5.247 3.483 8.43-.004 6.571-5.329 11.895-11.896 11.895-2.004-.001-3.973-.505-5.717-1.464L0 24zm6.549-3.834l.366.217c1.517.9 3.459 1.376 5.426 1.378 5.673 0 10.288-4.614 10.291-10.287.002-2.748-1.066-5.332-3.008-7.276C17.738 2.554 15.158 1.484 12.42 1.484c-5.676 0-10.292 4.615-10.295 10.288-.001 2.016.528 3.992 1.531 5.739l.238.411-1.01 3.693 3.773-.99z"/></svg>
                        Kendala Akun / Login
                    </a>

                    <a href="https://wa.me/6285862319524?text=Halo%20Tim%20IT%20Support%20Institut%20Hijau%20Indonesia%2C%20saya%20menemukan%20*KENDALA%20SISTEM*%20(seperti%20error%20aplikasi%2C%20halaman%20blank%2C%20atau%20gagal%20submit)%20pada%20LMS.%20Mohon%20bantuannya." target="_blank" class="wa-option-btn">
                        <svg class="wa-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.003 5.324 5.328 0 11.896 0c3.181.001 6.171 1.242 8.421 3.496 2.249 2.254 3.487 5.247 3.483 8.43-.004 6.571-5.329 11.895-11.896 11.895-2.004-.001-3.973-.505-5.717-1.464L0 24zm6.549-3.834l.366.217c1.517.9 3.459 1.376 5.426 1.378 5.673 0 10.288-4.614 10.291-10.287.002-2.748-1.066-5.332-3.008-7.276C17.738 2.554 15.158 1.484 12.42 1.484c-5.676 0-10.292 4.615-10.295 10.288-.001 2.016.528 3.992 1.531 5.739l.238.411-1.01 3.693 3.773-.99z"/></svg>
                        Kendala Sistem / Error
                    </a>

                    <a href="https://wa.me/6285862319524?text=Halo%20Tim%20IT%20Support%20Institut%20Hijau%20Indonesia%2C%20saya%20ingin%20bertanya%20atau%20melaporkan%20*KENDALA%20TEKNIS%20LAINNYA*%20terkait%20sistem%20LMS.%20Berikut%20detailnya%20%3A" target="_blank" class="wa-option-btn">
                        <svg class="wa-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.003 5.324 5.328 0 11.896 0c3.181.001 6.171 1.242 8.421 3.496 2.249 2.254 3.487 5.247 3.483 8.43-.004 6.571-5.329 11.895-11.896 11.895-2.004-.001-3.973-.505-5.717-1.464L0 24zm6.549-3.834l.366.217c1.517.9 3.459 1.376 5.426 1.378 5.673 0 10.288-4.614 10.291-10.287.002-2.748-1.066-5.332-3.008-7.276C17.738 2.554 15.158 1.484 12.42 1.484c-5.676 0-10.292 4.615-10.295 10.288-.001 2.016.528 3.992 1.531 5.739l.238.411-1.01 3.693 3.773-.99z"/></svg>
                        Kendala Teknis Lainnya
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .lms-support-section {
        margin-top: 56px;
        font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .lms-support-header {
        border-bottom: 1px solid var(--border-color, #e4e4e7);
        padding-bottom: 14px;
        margin-bottom: 28px;
    }

    .lms-support-title {
        font-size: 19px;
        font-weight: 800;
        letter-spacing: -0.3px;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--text-main, #18181b);
    }

    .lms-support-title-icon {
        width: 22px;
        height: 22px;
        color: var(--emerald-primary, #059669);
    }

    .lms-support-subtitle {
        font-size: 12.5px;
        color: var(--text-muted, #71717a);
        margin: 6px 0 0 0;
    }

    /* Grid Layout */
    .lms-support-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
    }

    @media (min-width: 768px) {
        .lms-support-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* Desain Kartu Kebersihan Tinggi */
    .lms-support-card {
        box-sizing: border-box;
        background-color: var(--bg-card, #ffffff);
        border: 1px solid var(--border-color, #e4e4e7);
        border-radius: 14px;
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 40px 32px 32px 32px;
        transition: all 0.25s ease;
    }

    .lms-support-card:hover {
        transform: translateY(-3px);
        border-color: var(--emerald-primary, #059669);
        box-shadow: 0 12px 24px -10px rgba(5, 150, 105, 0.15);
    }

    .lms-support-card.it-combined-card {
        border: 1px solid rgba(5, 150, 105, 0.2);
        background-color: rgba(5, 150, 105, 0.01);
    }

    .badge-urgent-tag {
        position: absolute;
        top: 14px;
        right: 14px;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        background-color: var(--emerald-primary, #059669);
        color: #ffffff;
        padding: 3px 9px;
        border-radius: 50px;
        letter-spacing: 0.5px;
    }

    /* Aturan Icon Utama */
    .lms-support-icon {
        color: var(--emerald-primary, #059669);
        margin-bottom: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .lms-support-icon svg {
        width: 30px;
        height: 30px;
    }

    /* Tipografi Label & Paragraf */
    .lms-support-label {
        font-size: 16px;
        font-weight: 750;
        color: var(--text-main, #18181b);
        margin: 0 0 10px 0;
    }

    .lms-support-text {
        font-size: 12.5px;
        color: var(--text-muted, #71717a);
        line-height: 1.6;
        margin: 0 0 24px 0;
        flex-grow: 1;
    }

    /* Grouping untuk Konten IT */
    .it-action-group {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
        width: 100%;
    }

    /* Desain Elegan Tautan/Email Link */
    .lms-support-link {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text-main, #18181b);
        text-decoration: none;
        border-bottom: 1px solid var(--border-color, #e4e4e7);
        padding-bottom: 2px;
        transition: all 0.2s ease;
        word-break: break-all;
    }

    .lms-support-link:hover {
        color: var(--emerald-primary, #059669);
        border-color: var(--emerald-primary, #059669);
    }

    /* Container Khusus Opsi WhatsApp */
    .wa-options-container {
        display: flex;
        flex-direction: column;
        gap: 8px;
        width: 100%;
        border-top: 1px dashed var(--border-color, #e4e4e7);
        padding-top: 16px;
    }

    .wa-options-title {
        font-size: 11px;
        font-weight: 700;
        color: var(--text-muted, #71717a);
        text-transform: uppercase;
        margin-bottom: 4px;
        letter-spacing: 0.3px;
    }

    /* Desain Tombol Opsi WhatsApp Sederhana Bersih */
    .wa-option-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid var(--emerald-primary, #059669) !important;
        background-color: transparent;
        color: var(--emerald-primary, #059669) !important;
        font-size: 12.5px;
        font-weight: 700;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.2s ease;
        box-sizing: border-box;
        width: 100%;
    }

    .wa-option-btn:hover {
        background-color: var(--emerald-primary, #059669);
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(5, 150, 105, 0.15);
    }

    .wa-icon {
        width: 14px;
        height: 14px;
    }
</style>

<!-- Modal Embed Resource -->
<div id="resource-modal" class="fixed inset-0 z-[9999] hidden bg-zinc-950/80 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white dark:bg-zinc-900 w-full max-w-5xl h-[85vh] rounded-3xl border border-emerald-100 dark:border-zinc-800 shadow-[0_20px_50px_rgba(4,120,87,0.15)] flex flex-col overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-emerald-800 to-teal-900 p-5 text-white flex justify-between items-center shrink-0">
            <div>
                <h3 id="resource-modal-title" class="font-black text-sm md:text-base uppercase tracking-tight">Resource Viewer</h3>
            </div>
            <button onclick="closeResourceEmbed()" class="text-white/80 hover:text-white hover:scale-110 p-1 transition">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <!-- Body (Embed Container) -->
        <div class="flex-grow bg-zinc-100 dark:bg-zinc-950 relative flex flex-col justify-between p-4">
            <div id="resource-embed-container" class="w-full h-full rounded-2xl overflow-hidden border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 flex items-center justify-center">
                <iframe id="resource-iframe" class="w-full h-full" src="" frameborder="0" allowfullscreen></iframe>
            </div>
        </div>
        <!-- Footer -->
        <div class="bg-zinc-50 dark:bg-zinc-900/50 p-4 border-t border-zinc-200/60 dark:border-zinc-800 shrink-0 flex flex-col sm:flex-row gap-3 sm:items-center justify-between">
            <span class="text-xs text-zinc-500 dark:text-zinc-400 font-bold">Jika file tidak tampil otomatis, silakan klik tombol Buka di Tab Baru.</span>
            <div class="flex gap-2">
                <a id="resource-open-tab" href="" target="_blank" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-750 text-white text-[11px] font-black uppercase tracking-wider rounded-xl transition text-center">
                    Buka di Tab Baru
                </a>
                <button onclick="closeResourceEmbed()" class="px-5 py-2.5 bg-zinc-200 hover:bg-zinc-300 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300 text-[11px] font-black uppercase tracking-wider rounded-xl transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function openResourceEmbed(name, url, type) {
        const modal = document.getElementById('resource-modal');
        const modalTitle = document.getElementById('resource-modal-title');
        const iframe = document.getElementById('resource-iframe');
        const openTabLink = document.getElementById('resource-open-tab');
        
        modalTitle.textContent = name;
        openTabLink.href = url;
        
        // Coba embed URL di iframe
        iframe.src = url;
        
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeResourceEmbed() {
        const modal = document.getElementById('resource-modal');
        const iframe = document.getElementById('resource-iframe');
        
        iframe.src = '';
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
</script>

@endsection