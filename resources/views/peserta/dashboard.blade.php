@extends('peserta.layouts.app')

@section('title', 'Dashboard LMS')

@section('content')
<div class="space-y-6 md:space-y-10 py-4 max-w-7xl mx-auto px-2 sm:px-4">

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="bg-eco-50 dark:bg-zinc-900 border-l-4 border-eco-600 dark:border-emerald-500 text-eco-900 dark:text-zinc-100 p-4 rounded-xl md:rounded-2xl shadow-sm transition-all duration-300">
            <div class="flex items-center gap-3">
                <svg class="h-5 w-5 text-eco-600 dark:text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-xs md:text-sm font-semibold tracking-wide">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    {{-- Hero Section Welcome Banner (Super Responsive & Ringan) --}}
    <div class="relative bg-gradient-to-br from-eco-800 to-eco-900 dark:from-zinc-900 dark:to-zinc-950 rounded-2xl md:rounded-[2.5rem] p-6 sm:p-8 md:p-12 shadow-xl overflow-hidden text-white border border-eco-700/30 dark:border-zinc-800">
        {{-- Ornamen Latar Belakang Dioptimalkan Agar Ringan di Perangkat Mobile --}}
        <div class="absolute -top-12 -right-12 w-48 h-48 md:w-64 md:h-64 bg-eco-600/20 dark:bg-emerald-500/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-1/4 w-60 h-60 md:w-80 md:h-80 bg-eco-700/10 dark:bg-zinc-800/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            {{-- Bagian Teks Penyambung --}}
            <div class="max-w-2xl space-y-3 order-2 md:order-1">
                <span class="inline-block text-[9px] md:text-[10px] font-black tracking-widest uppercase bg-eco-700/50 dark:bg-zinc-800 text-eco-200 dark:text-emerald-400 px-2.5 py-1 rounded-lg border border-eco-600/30">
                    Pusat Pembelajaran
                </span>
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-black tracking-tight text-white leading-tight">
                    Selamat datang kembali, <span class="text-emerald-400 block sm:inline">{{ session('user')['name'] }}</span>
                </h1>
                <p class="text-xs md:text-sm text-eco-100/70 dark:text-zinc-400 leading-relaxed font-medium max-w-lg">
                    Halaman dasbor akademis Anda. Seluruh data kompetensi dan riwayat pelatihan Anda telah terintegrasi dengan aman dari sistem pusat.
                </p>
            </div>

            {{-- Komponen Ilustrasi Selamat Datang --}}
            <div class="order-1 md:order-2 flex-shrink-0 self-start md:self-center bg-white/10 dark:bg-zinc-800/50 p-2.5 rounded-2xl border border-white/10 dark:border-zinc-700/30 backdrop-blur-sm shadow-inner transition-transform duration-300 hover:scale-105">
                <img src="{{ asset('images/icons/welcome.webp') }}"
                     alt="Selamat Datang di E-Learning IHI"
                     width="64"
                     height="64"
                     decoding="async"
                     class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 object-contain"
                     loading="eager">
            </div>
        </div>
    </div>

    {{-- Section Tenggat Waktu Dekat --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between border-b border-zinc-200 dark:border-zinc-800/60 pb-3">
            <div>
                <h2 class="text-lg md:text-xl font-black text-zinc-900 dark:text-zinc-100 tracking-tight flex items-center gap-2">
                    <span class="flex h-3 w-3 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-rose-500"></span>
                    </span>
                    Tenggat Waktu Dekat
                </h2>
                <p class="text-[11px] md:text-xs text-zinc-500 mt-0.5">Tugas, kuis, dan presensi mendesak yang membutuhkan tindakan Anda.</p>
            </div>
        </div>

        @if($deadlines->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($deadlines as $deadline)
                    @php
                        $diff = now()->diffInSeconds($deadline['due_date'], false);
                        if ($diff < 0) {
                            $timeLeft = 'Terlewat';
                            $badgeClass = 'bg-rose-100 text-rose-800 dark:bg-rose-950/40 dark:text-rose-400 border border-rose-200/60';
                        } elseif ($diff < 3600) {
                            $timeLeft = round($diff / 60) . ' menit lagi';
                            $badgeClass = 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300 border border-rose-500 animate-pulse';
                        } elseif ($diff < 86400) {
                            $timeLeft = round($diff / 3600) . ' jam lagi';
                            $badgeClass = 'bg-amber-100 text-amber-800 dark:bg-amber-950/40 dark:text-amber-400 border border-amber-200/60';
                        } else {
                            $timeLeft = round($diff / 86400) . ' hari lagi';
                            $badgeClass = 'bg-blue-50 text-blue-800 dark:bg-zinc-800 dark:text-zinc-300 border border-zinc-200/60';
                        }
                    @endphp
                    <div class="group relative bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 p-5 flex flex-col justify-between hover:shadow-lg transition-all duration-300">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 text-[9px] font-black uppercase rounded-md tracking-wider
                                    @if($deadline['type'] === 'assignment') bg-blue-100 text-blue-800 dark:bg-blue-950/40 dark:text-blue-400 @elseif($deadline['type'] === 'quiz') bg-purple-100 text-purple-800 dark:bg-purple-950/40 dark:text-purple-400 @else bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-400 @endif">
                                    {{ $deadline['type_label'] }}
                                </span>
                                <span class="px-2 py-0.5 text-[9px] font-bold rounded {{ $badgeClass }}">
                                    {{ $timeLeft }}
                                </span>
                            </div>

                            <div>
                                <h3 class="text-sm md:text-base font-extrabold text-zinc-900 dark:text-zinc-100 leading-snug line-clamp-1">
                                    {{ $deadline['title'] }}
                                </h3>
                                <p class="text-[11px] text-zinc-400 dark:text-zinc-500 font-bold">
                                    {{ $deadline['class_title'] }} • {{ $deadline['program_name'] ?? '' }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-zinc-100 dark:border-zinc-800/80 pt-3 gap-4">
                            <div class="text-[10px] text-zinc-400 dark:text-zinc-500">
                                Batas: <span class="font-bold text-zinc-600 dark:text-zinc-300">{{ $deadline['due_date']->format('d M, H:i') }} WIB</span>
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
            <div class="bg-emerald-50 dark:bg-zinc-900/40 border border-emerald-100 dark:border-zinc-800 p-4 rounded-2xl flex items-center gap-3">
                <img src="{{ asset('images/icons/success.webp') }}" alt="Semua Tugas Beres" width="48" height="48" decoding="async" loading="lazy" class="w-12 h-12 shrink-0 object-contain">
                <div>
                    <h4 class="text-xs md:text-sm font-black text-emerald-950 dark:text-emerald-400">Semua Tugas Beres!</h4>
                    <p class="text-[11px] text-emerald-850/70 dark:text-zinc-400 mt-0.5">Bagus sekali! Tidak ada tugas, kuis, atau presensi mepet yang perlu Anda selesaikan untuk saat ini.</p>
                </div>
            </div>
        @endif
    </section>

    {{-- Section Kelas Akan Datang --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between border-b border-zinc-200 dark:border-zinc-800/60 pb-3">
            <div>
                <h2 class="text-lg md:text-xl font-black text-zinc-900 dark:text-zinc-100 tracking-tight flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Kelas Akan Datang
                </h2>
                <p class="text-[11px] md:text-xs text-zinc-500 mt-0.5">Jadwal sesi belajar terdekat yang akan segera berlangsung.</p>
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
                            $dayBadgeClass = 'bg-emerald-650 text-white animate-pulse';
                        } elseif ($isTomorrow) {
                            $dayBadge = 'Besok';
                            $dayBadgeClass = 'bg-amber-500 text-white';
                        } else {
                            $dayBadge = $class->execution_date->format('d M Y');
                            $dayBadgeClass = 'bg-zinc-100 dark:bg-zinc-800 text-zinc-650 dark:text-zinc-400';
                        }
                    @endphp
                    <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 p-5 flex flex-col justify-between hover:shadow-lg transition-all duration-300">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-2.5 py-0.5 text-[9px] font-black uppercase rounded {{ $dayBadgeClass }}">
                                    {{ $dayBadge }}
                                </span>
                                <span class="text-[9px] font-black uppercase text-blue-600 dark:text-emerald-400 bg-blue-50 dark:bg-zinc-800 px-2 py-0.5 rounded">
                                    {{ $class->location_type }}
                                </span>
                            </div>

                            <h3 class="text-sm md:text-base font-extrabold text-zinc-900 dark:text-zinc-100 leading-snug line-clamp-2">
                                {{ $class->title }}
                            </h3>
                            <p class="text-[11px] text-zinc-400 dark:text-zinc-500 font-bold mt-1">
                                {{ $class->program_name ?? 'Program' }}
                            </p>
                        </div>

                        <div class="mt-4 border-t border-zinc-100 dark:border-zinc-800/80 pt-3">
                            <div class="flex items-center justify-between text-[11px] text-zinc-500 dark:text-zinc-400 font-bold mb-3">
                                <div class="flex items-center gap-1">
                                    <span>Jadwal:</span>
                                    <span>{{ substr($class->start_time, 0, 5) }} - {{ substr($class->end_time, 0, 5) }} WIB</span>
                                </div>
                            </div>
                            <a href="{{ route('participant.classes.show', $class->id) }}" class="block text-center w-full bg-slate-900 dark:bg-zinc-800 text-white text-[10px] font-black py-2.5 rounded-xl hover:bg-emerald-600 transition">
                                LIHAT KELAS
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-zinc-50 dark:bg-zinc-900/20 border border-zinc-200 dark:border-zinc-800 p-4 rounded-2xl flex items-center gap-3">
                <img src="{{ asset('images/icons/task.webp') }}" alt="Jadwal Kelas" width="48" height="48" decoding="async" loading="lazy" class="w-12 h-12 shrink-0 object-contain">
                <div>
                    <h4 class="text-xs md:text-sm font-black text-zinc-850 dark:text-zinc-350">Tidak Ada Kelas Dekat</h4>
                    <p class="text-[11px] text-zinc-500 mt-0.5">Belum ada jadwal kelas terdekat yang terdaftar untuk Anda.</p>
                </div>
            </div>
        @endif
    </section>

    {{-- Section Daftar Program --}}
    <section class="space-y-4 md:space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-zinc-200 dark:border-zinc-800/60 pb-4 md:pb-6">
            <div>
                <h2 class="text-lg md:text-xl font-black text-zinc-900 dark:text-zinc-100 tracking-tight">Program Pembelajaran</h2>
                <p class="text-[11px] md:text-xs text-zinc-500 mt-0.5">Daftar kurikulum aktif yang wajib Anda selesaikan.</p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-center bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 px-3 py-1.5 md:px-4 md:py-2 rounded-xl md:rounded-2xl shadow-sm">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-[9px] md:text-[10px] font-black uppercase tracking-wider text-zinc-600 dark:text-zinc-300">
                    {{ session()->has('my_programs') ? count(session('my_programs')) : 0 }} Modul Aktif
                </span>
            </div>
        </div>

        @if(session()->has('my_programs') && count(session('my_programs')) > 0)
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach(session('my_programs') as $program)
                    @php
                        $isDeactivated = isset($deactivatedPrograms) && isset($deactivatedPrograms[$program['program_id']]);
                        $cardPalette = ($programThemeMap[$program['program_id']] ?? \App\Support\ProgramTheme::palette($program['theme_color'] ?? null));
                        $cardShades = $cardPalette['shades'];
                    @endphp
                    <div class="group bg-white dark:bg-zinc-900 rounded-2xl md:rounded-3xl border {{ $isDeactivated ? 'border-zinc-200 dark:border-zinc-800 opacity-70' : 'border-zinc-200 dark:border-zinc-800 hover:shadow-xl' }} p-5 md:p-6 flex flex-col justify-between transition-all duration-300 will-change-transform"
                         style="{{ $isDeactivated ? '' : 'border-top: 4px solid ' . $cardShades['600'] . ';' }}">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3 md:mb-4">
                                @if($isDeactivated)
                                    <span class="px-2 py-0.5 md:px-3 md:py-1 text-[8px] md:text-[9px] font-black uppercase bg-rose-50 dark:bg-rose-950/35 text-rose-700 dark:text-rose-400 rounded-md md:rounded-lg border border-rose-100 dark:border-rose-900/30">
                                        Dinonaktifkan
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 md:px-3 md:py-1 text-[8px] md:text-[9px] font-black uppercase rounded-md md:rounded-lg border"
                                          style="background-color: {{ $cardShades['50'] }}; color: {{ $cardShades['700'] }}; border-color: {{ $cardShades['200'] }};">
                                        Aktif
                                    </span>
                                @endif
                                <span class="text-[8px] md:text-[9px] font-bold text-zinc-400 font-mono truncate max-w-[150px]">
                                    NIP: {{ $program['nomor_induk'] ?? '---' }}
                                </span>
                            </div>

                            <h3 class="text-sm md:text-base font-black text-zinc-900 dark:text-zinc-100 leading-snug mb-2 transition-colors line-clamp-2">
                                {{ $program['program_name'] }}
                            </h3>

                            <p class="text-[11px] md:text-xs text-zinc-500 leading-relaxed mb-4 line-clamp-3">
                                {{ $isDeactivated ? 'Akses Anda ke kelas selanjutnya pada program ini dinonaktifkan.' : 'Lanjutkan progres pemenuhan materi belajar Anda untuk mempersiapkan kelulusan ujian sertifikasi resmi.' }}
                            </p>
                        </div>

                        <div>
                            @if($isDeactivated)
                                <div class="mb-4 p-3 bg-rose-50 dark:bg-rose-950/20 border border-rose-100 dark:border-rose-900/30 rounded-xl text-[10px] font-bold text-rose-700 dark:text-rose-400 leading-normal">
                                    <strong>Alasan:</strong> "{{ $deactivatedPrograms[$program['program_id']]->reason ?? 'Tidak memenuhi syarat kelulusan minimum.' }}"
                                </div>
                                <button disabled class="w-full flex justify-center items-center gap-2 px-4 py-2.5 md:py-3 rounded-xl bg-zinc-150 dark:bg-zinc-800 text-zinc-400 dark:text-zinc-600 text-[10px] md:text-xs font-black uppercase tracking-widest cursor-not-allowed">
                                    Akses Ditutup
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </button>
                            @else
                                <a href="{{ route('program.dashboard', $program['program_id']) }}"
                                   class="w-full flex justify-center items-center gap-2 px-4 py-2.5 md:py-3 rounded-xl text-white text-[10px] md:text-xs font-black uppercase tracking-widest transition-all duration-200 shadow-md hover:shadow-lg hover:opacity-90 active:scale-[0.99]"
                                   style="background-color: {{ $cardShades['600'] }};">
                                    Akses Kelas
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Tampilan Kosong --}}
            <div class="bg-amber-50 dark:bg-zinc-900/50 border border-amber-200 dark:border-amber-900/30 p-4 md:p-6 rounded-2xl md:rounded-3xl flex gap-3 md:gap-4 items-center">
                <img src="{{ asset('images/icons/empty-material.webp') }}" alt="Belum Ada Kelas" width="56" height="56" decoding="async" loading="lazy" class="w-14 h-14 flex-shrink-0 object-contain">
                <div>
                    <h4 class="text-xs md:text-sm font-black text-amber-900 dark:text-zinc-100">Belum Ada Kelas Terdaftar</h4>
                    <p class="text-[11px] md:text-xs text-amber-800/70 dark:text-zinc-400 mt-0.5 max-w-md">Anda belum terdaftar dalam program pembelajaran apa pun atau status verifikasi Anda sedang dalam peninjauan.</p>
                </div>
            </div>
        @endif
    </section>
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

@endsection
