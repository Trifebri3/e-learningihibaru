<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direktori Narasumber - Institut Hijau Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        eco: {
                            50: '#f4f7f4',
                            100: '#e6ede6',
                            200: '#ccdccd',
                            600: '#4a7c59',
                            700: '#3b6347',
                            850: '#26422f',
                            900: '#1b3022',
                        },
                        nature: '#faf9f5'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-nature font-sans antialiased min-h-screen text-eco-900 pb-16">

    <!-- Top Navigation -->
    <header class="bg-white border-b border-eco-100/40 sticky top-0 z-50 backdrop-blur-md bg-white/95">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2">
                <img src="https://program.instituthijauindonesia.or.id/images/logo.webp" alt="Logo Institut Hijau Indonesia" class="h-10 w-auto object-contain">
            </a>
            <a href="{{ route('login') }}" class="px-5 py-2 text-xs font-black uppercase tracking-wider text-eco-700 bg-eco-50 hover:bg-eco-100 rounded-xl transition border border-eco-200/50">
                Masuk Portal Peserta &rarr;
            </a>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">

        @if($mode === 'speakers')
            <!-- Breadcrumb Navigation -->
            <div class="mb-6">
                <a href="{{ route('public.speakers.index') }}" class="inline-flex items-center gap-2 text-xs font-black uppercase tracking-wider text-eco-700 bg-white hover:bg-eco-50 px-4 py-2.5 rounded-xl transition border border-eco-200/50 shadow-sm">
                    &larr; Kembali ke Daftar Program
                </a>
            </div>

            <!-- Hero Section for Speakers list of selected Program -->
            <div class="text-center space-y-4 max-w-3xl mx-auto mb-12">
                <span class="px-3 py-1 bg-eco-600/10 text-eco-700 text-[10px] font-black uppercase tracking-widest rounded-full">Narasumber Program</span>
                <h1 class="text-2xl sm:text-4xl font-black text-eco-900 tracking-tight leading-none">
                    {{ $program['name'] ?? $program['program_name'] ?? 'Program #' . $program['id'] }}
                </h1>
                <p class="text-sm text-eco-700/60 leading-relaxed max-w-xl mx-auto">
                    Daftar narasumber, pakar, dan praktisi lingkungan hidup yang memandu pembelajaran pada program ini.
                </p>
            </div>

            <!-- Search Bar for Speakers -->
            <div class="max-w-2xl mx-auto mb-16">
                <form action="{{ route('public.speakers.index') }}" method="GET" class="relative">
                    <input type="hidden" name="program_id" value="{{ $program['id'] }}">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama narasumber atau kepakaran..." 
                           class="w-full pl-12 pr-28 py-3.5 bg-white border border-eco-200/80 rounded-2xl shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-eco-600/30 focus:border-eco-600 transition-all text-eco-900 placeholder-eco-700/40">
                    <span class="absolute left-4 top-4 text-eco-600/40">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <div class="absolute right-2 top-2 flex gap-1.5">
                        @if(!empty($search))
                            <a href="{{ route('public.speakers.index', ['program_id' => $program['id']]) }}" class="px-4 py-2 bg-eco-100 hover:bg-eco-200/70 text-eco-700 text-xs font-bold rounded-xl transition flex items-center justify-center">
                                Reset
                            </a>
                        @endif
                        <button type="submit" class="px-5 py-2 bg-eco-600 hover:bg-eco-700 text-white text-xs font-bold rounded-xl transition-all shadow-md">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            <!-- Section 1: Speakers Grid -->
            <div class="space-y-6">
                <div class="flex items-center gap-4 border-b border-eco-100/50 pb-4">
                    <div class="w-2.5 h-6 bg-eco-600 rounded-full"></div>
                    <h2 class="text-xl sm:text-2xl font-black tracking-tight text-eco-900">Daftar Narasumber</h2>
                    <span class="text-xs font-bold bg-eco-100/50 text-eco-700 border border-eco-200/30 px-3 py-1 rounded-full uppercase shrink-0">
                        {{ $speakers->total() }} Terdaftar
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($speakers as $speaker)
                        @php
                            $igUrl = null;
                            if (!empty($speaker->social_media['instagram'])) {
                                $igHandle = trim($speaker->social_media['instagram']);
                                if (str_starts_with($igHandle, '@')) {
                                    $igHandle = substr($igHandle, 1);
                                }
                                $igUrl = str_starts_with($igHandle, 'http') ? $igHandle : 'https://instagram.com/' . $igHandle;
                            }

                            $liUrl = null;
                            if (!empty($speaker->social_media['linkedin'])) {
                                $liUrl = trim($speaker->social_media['linkedin']);
                                if (!str_starts_with($liUrl, 'http')) {
                                    $liUrl = 'https://linkedin.com/in/' . $liUrl;
                                }
                            }
                        @endphp
                        <div onclick="openSpeakerModal('{{ addslashes($speaker->name) }}', '{{ addslashes(str_replace(["\r\n", "\r", "\n"], "\\n", $speaker->bio ?? 'Tidak ada deskripsi biografi.')) }}', '{{ $speaker->photo_path ? asset('storage/' . $speaker->photo_path) : '' }}', '{{ $igUrl ?? '' }}', '{{ $liUrl ?? '' }}', 'Narasumber Kelas')"
                             class="bg-white p-6 rounded-3xl border border-eco-100/40 shadow-sm hover:shadow-md hover:border-eco-300 transition-all flex flex-col justify-between group relative overflow-hidden cursor-pointer">
                            <div class="absolute -top-12 -right-12 w-24 h-24 bg-eco-50/30 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                            <div class="space-y-4 z-10">
                                <!-- Header Block: Image & Name -->
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 rounded-full overflow-hidden border border-eco-100 bg-eco-50 shrink-0 shadow-sm">
                                        @if($speaker->photo_path)
                                            <img src="{{ asset('storage/' . $speaker->photo_path) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-eco-600 font-bold text-xl select-none bg-eco-100">
                                                👤
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="font-extrabold text-eco-900 group-hover:text-eco-700 transition text-sm sm:text-base leading-tight">{{ $speaker->name }}</h3>
                                        <span class="text-[9px] font-bold text-eco-600 uppercase tracking-widest block mt-0.5">Narasumber Kelas</span>
                                    </div>
                                </div>

                                <!-- Bio description -->
                                <p class="text-xs text-eco-700/70 leading-relaxed font-medium line-clamp-3">
                                    {{ $speaker->bio ?? 'Tidak ada deskripsi biografi.' }}
                                </p>
                            </div>

                            <!-- Social Media Buttons -->
                            <div class="mt-6 pt-4 border-t border-eco-50 z-10 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    @if($igUrl)
                                        <a href="{{ $igUrl }}" target="_blank" onclick="event.stopPropagation()" class="w-8 h-8 rounded-xl bg-pink-50 border border-pink-100 text-pink-600 flex items-center justify-center hover:bg-pink-100 transition-all" title="Instagram">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                                            </svg>
                                        </a>
                                    @endif
                                    @if($liUrl)
                                        <a href="{{ $liUrl }}" target="_blank" onclick="event.stopPropagation()" class="w-8 h-8 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-100 transition-all" title="LinkedIn">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.779-1.75-1.75s.784-1.75 1.75-1.75 1.75.779 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                                <span class="text-xs font-bold text-eco-600 group-hover:text-eco-700 transition-colors flex items-center gap-1 select-none">
                                    Lihat Detail
                                    <svg class="w-3.5 h-3.5 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-24 text-center space-y-3 bg-white border border-eco-100/40 rounded-3xl">
                            <div class="text-4xl">👤</div>
                            <h3 class="font-extrabold text-lg text-eco-900">Tidak ada narasumber</h3>
                            <p class="text-xs text-eco-700/60 max-w-sm mx-auto">Kami tidak dapat menemukan data narasumber untuk program ini yang sesuai dengan pencarian Anda.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination for Speakers -->
                @if($speakers instanceof \Illuminate\Pagination\LengthAwarePaginator && $speakers->hasPages())
                    <div class="mt-12 flex justify-center">
                        <div class="bg-white px-4 py-3 rounded-2xl border border-eco-100/60 shadow-sm">
                            {{ $speakers->appends(request()->query())->links() }}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Section 2: Tim Panitia Section -->
            @if(count($committees) > 0)
                <div class="mt-20 space-y-6">
                    <div class="flex items-center gap-4 border-b border-eco-100/50 pb-4">
                        <div class="w-2.5 h-6 bg-eco-600 rounded-full"></div>
                        <h2 class="text-xl sm:text-2xl font-black tracking-tight text-eco-900">Tim Panitia</h2>
                        <span class="text-xs font-bold bg-eco-100/50 text-eco-700 border border-eco-200/30 px-3 py-1 rounded-full uppercase shrink-0">
                            {{ count($committees) }} Anggota
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($committees as $member)
                            @php
                                $igUrl = null;
                                if (!empty($member->social_media['instagram'])) {
                                    $igHandle = trim($member->social_media['instagram']);
                                    if (str_starts_with($igHandle, '@')) {
                                        $igHandle = substr($igHandle, 1);
                                    }
                                    $igUrl = str_starts_with($igHandle, 'http') ? $igHandle : 'https://instagram.com/' . $igHandle;
                                }

                                $liUrl = null;
                                if (!empty($member->social_media['linkedin'])) {
                                    $liUrl = trim($member->social_media['linkedin']);
                                    if (!str_starts_with($liUrl, 'http')) {
                                        $liUrl = 'https://linkedin.com/in/' . $liUrl;
                                    }
                                }
                            @endphp
                            <div onclick="openSpeakerModal('{{ addslashes($member->name) }}', '{{ addslashes(str_replace(["\r\n", "\r", "\n"], "\\n", $member->bio ?? 'Tidak ada deskripsi biografi.')) }}', '{{ $member->photo_path ? asset('storage/' . $member->photo_path) : '' }}', '{{ $igUrl ?? '' }}', '{{ $liUrl ?? '' }}', 'Panitia - {{ addslashes($member->role) }}')"
                                 class="bg-white p-6 rounded-3xl border border-eco-100/40 shadow-sm hover:shadow-md hover:border-eco-300 transition-all flex flex-col justify-between group relative overflow-hidden cursor-pointer">
                                <div class="absolute -top-12 -right-12 w-24 h-24 bg-eco-50/30 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                                <div class="space-y-4 z-10">
                                    <!-- Header Block -->
                                    <div class="flex items-center gap-4">
                                        <div class="w-14 h-14 rounded-full overflow-hidden border border-eco-100 bg-eco-50 shrink-0 shadow-sm">
                                            @if($member->photo_path)
                                                <img src="{{ asset('storage/' . $member->photo_path) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-eco-600 font-bold text-xl select-none bg-eco-100">
                                                    👤
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <h3 class="font-extrabold text-eco-900 group-hover:text-eco-700 transition text-sm sm:text-base leading-tight">{{ $member->name }}</h3>
                                            <span class="text-[9px] font-bold text-eco-600 uppercase tracking-widest block mt-0.5">{{ $member->role }}</span>
                                        </div>
                                    </div>

                                    <!-- Bio description -->
                                    <p class="text-xs text-eco-700/70 leading-relaxed font-medium line-clamp-3">
                                        {{ $member->bio ?? 'Tidak ada deskripsi biografi.' }}
                                    </p>
                                </div>

                                <!-- Social Media Buttons -->
                                <div class="mt-6 pt-4 border-t border-eco-50 z-10 flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        @if($igUrl)
                                            <a href="{{ $igUrl }}" target="_blank" onclick="event.stopPropagation()" class="w-8 h-8 rounded-xl bg-pink-50 border border-pink-100 text-pink-600 flex items-center justify-center hover:bg-pink-100 transition-all" title="Instagram">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                                                </svg>
                                            </a>
                                        @endif
                                        @if($liUrl)
                                            <a href="{{ $liUrl }}" target="_blank" onclick="event.stopPropagation()" class="w-8 h-8 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-100 transition-all" title="LinkedIn">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.779-1.75-1.75s.784-1.75 1.75-1.75 1.75.779 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                    <span class="text-xs font-bold text-eco-600 group-hover:text-eco-700 transition-colors flex items-center gap-1 select-none">
                                        Lihat Detail
                                        <svg class="w-3.5 h-3.5 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        @else
            <!-- Hero Section for Programs Directory -->
            <div class="text-center space-y-4 max-w-3xl mx-auto mb-12">
                <span class="px-3 py-1 bg-eco-600/10 text-eco-700 text-[10px] font-black uppercase tracking-widest rounded-full">Program Pembelajaran</span>
                <h1 class="text-3xl sm:text-4xl font-black text-eco-900 tracking-tight leading-none">Direktori Program</h1>
                <p class="text-sm text-eco-700/60 leading-relaxed max-w-xl mx-auto">
                    Pilih salah satu program di bawah ini untuk melihat daftar narasumber, pakar, dan praktisi lingkungan hidup yang memandu pembelajarannya.
                </p>
            </div>

            <!-- Search Bar for Programs -->
            <div class="max-w-2xl mx-auto mb-16">
                <form action="{{ route('public.speakers.index') }}" method="GET" class="relative">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama program..." 
                           class="w-full pl-12 pr-28 py-3.5 bg-white border border-eco-200/80 rounded-2xl shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-eco-600/30 focus:border-eco-600 transition-all text-eco-900 placeholder-eco-700/40">
                    <span class="absolute left-4 top-4 text-eco-600/40">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <div class="absolute right-2 top-2 flex gap-1.5">
                        @if(!empty($search))
                            <a href="{{ route('public.speakers.index') }}" class="px-4 py-2 bg-eco-100 hover:bg-eco-200/70 text-eco-700 text-xs font-bold rounded-xl transition flex items-center justify-center">
                                Reset
                            </a>
                        @endif
                        <button type="submit" class="px-5 py-2 bg-eco-600 hover:bg-eco-700 text-white text-xs font-bold rounded-xl transition-all shadow-md">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            <!-- Programs Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($programs as $prog)
                    @php
                        $progName = $prog['name'] ?? $prog['program_name'] ?? 'Program #' . $prog['id'];
                    @endphp
                    <a href="{{ route('public.speakers.index', ['program_id' => $prog['id']]) }}" 
                       class="bg-white p-6 rounded-3xl border border-eco-100/40 shadow-sm hover:shadow-md hover:border-eco-350 transition-all flex flex-col justify-between group relative overflow-hidden">
                        <div class="absolute -top-12 -right-12 w-24 h-24 bg-eco-50/30 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="space-y-4 z-10 flex-1 flex flex-col justify-between">
                            <div class="space-y-2">
                                <span class="px-2.5 py-0.5 bg-eco-600/10 text-eco-700 text-[9px] font-black uppercase tracking-wider rounded-full">
                                    Program LMS
                                </span>
                                <h3 class="font-black text-eco-900 group-hover:text-eco-700 transition text-base leading-tight mt-1">
                                    {{ $progName }}
                                </h3>
                            </div>
                            
                            <div class="pt-4 border-t border-eco-50 flex items-center justify-between mt-6">
                                <span class="text-xs font-bold text-eco-600 bg-eco-50/60 px-3 py-1 rounded-full uppercase shrink-0">
                                    {{ $prog['speaker_count'] }} Narasumber
                                </span>
                                <span class="text-xs font-bold text-eco-600 group-hover:text-eco-700 transition-colors flex items-center gap-1">
                                    Lihat Detail
                                    <svg class="w-3.5 h-3.5 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-24 text-center space-y-3 bg-white border border-eco-100/40 rounded-3xl">
                        <div class="text-4xl">🌾</div>
                        <h3 class="font-extrabold text-lg text-eco-900">Tidak ada program</h3>
                        <p class="text-xs text-eco-700/60 max-w-sm mx-auto">Kami tidak dapat menemukan data program pembelajaran yang sesuai dengan pencarian Anda.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination for Programs -->
            @if($programs instanceof \Illuminate\Pagination\LengthAwarePaginator && $programs->hasPages())
                <div class="mt-12 flex justify-center">
                    <div class="bg-white px-4 py-3 rounded-2xl border border-eco-100/60 shadow-sm">
                        {{ $programs->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif

        @endif

    </main>

    <!-- Footer -->
    <footer class="mt-24 border-t border-eco-100/40 pt-8 text-center text-xs text-eco-700/40">
        <p>&copy; 2026 Institut Hijau Indonesia. All rights reserved.</p>
    </footer>

    <!-- Speaker Detail Modal -->
    <div id="speakerDetailModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 sm:p-6 bg-eco-900/60 backdrop-blur-sm transition-opacity duration-300 opacity-0">
        <div class="bg-white rounded-3xl w-full max-w-2xl overflow-hidden shadow-2xl border border-eco-100 transform scale-95 opacity-0 transition-all duration-300 flex flex-col max-h-[90vh]">
            
            <!-- Modal Header -->
            <div class="relative bg-eco-50/50 p-6 sm:p-8 border-b border-eco-100 flex items-start justify-between">
                <div class="flex items-center gap-4 sm:gap-6">
                    <div id="modalSpeakerAvatarContainer" class="w-20 h-20 sm:w-24 sm:h-24 rounded-full overflow-hidden border-2 border-white bg-eco-100 shrink-0 shadow-md">
                        <img id="modalSpeakerPhoto" src="" class="w-full h-full object-cover hidden">
                        <div id="modalSpeakerInitials" class="w-full h-full flex items-center justify-center text-eco-600 font-bold text-3xl select-none">
                            👤
                        </div>
                    </div>
                    <div>
                        <h3 id="modalSpeakerName" class="text-xl sm:text-2xl font-black text-eco-900 leading-tight"></h3>
                        <span id="modalSpeakerSubtitle" class="text-xs font-bold text-eco-600 uppercase tracking-widest block mt-1">Narasumber Kelas</span>
                    </div>
                </div>
                
                <button onclick="closeSpeakerModal()" class="w-8 h-8 rounded-full bg-white border border-eco-200/50 text-eco-700 hover:bg-eco-50 transition flex items-center justify-center shadow-sm" title="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="p-6 sm:p-8 overflow-y-auto flex-1 space-y-6">
                <div>
                    <h4 class="text-xs font-bold text-eco-700/40 uppercase tracking-widest mb-2">Biografi Lengkap</h4>
                    <p id="modalSpeakerBio" class="text-sm text-eco-900 leading-relaxed font-medium whitespace-pre-line"></p>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="p-6 sm:p-8 border-t border-eco-50 bg-nature/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="text-xs font-bold text-eco-700/40 uppercase tracking-widest">Hubungi:</span>
                    <div id="modalSocialContainer" class="flex gap-2">
                        <a id="modalIgLink" href="" target="_blank" class="w-9 h-9 rounded-xl bg-pink-50 border border-pink-100 text-pink-600 flex items-center justify-center hover:bg-pink-100 transition-all hidden" title="Instagram">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                            </svg>
                        </a>
                        <a id="modalLiLink" href="" target="_blank" class="w-9 h-9 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-100 transition-all hidden" title="LinkedIn">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.779-1.75-1.75s.784-1.75 1.75-1.75 1.75.779 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                            </svg>
                        </a>
                        <span id="noSocialText" class="text-xs text-eco-700/50 italic hidden">Tidak ada media sosial terdaftar</span>
                    </div>
                </div>
                
                <button onclick="closeSpeakerModal()" class="w-full sm:w-auto px-6 py-2.5 bg-eco-600 hover:bg-eco-700 text-white text-xs font-bold rounded-xl transition shadow-md">
                    Tutup Detail
                </button>
            </div>
            
        </div>
    </div>

    <script>
        function openSpeakerModal(name, bio, photoUrl, instagram, linkedin, subtitle) {
            const modal = document.getElementById('speakerDetailModal');
            const container = modal.querySelector('.transform');
            
            // Set fields
            document.getElementById('modalSpeakerName').innerText = name;
            document.getElementById('modalSpeakerBio').innerText = bio;
            document.getElementById('modalSpeakerSubtitle').innerText = subtitle || 'Narasumber Kelas';
            
            // Handle Photo
            const img = document.getElementById('modalSpeakerPhoto');
            const initials = document.getElementById('modalSpeakerInitials');
            if (photoUrl) {
                img.src = photoUrl;
                img.classList.remove('hidden');
                initials.classList.add('hidden');
            } else {
                img.src = '';
                img.classList.add('hidden');
                initials.classList.remove('hidden');
                // Set initial letters
                const nameParts = name.split(' ');
                const initialsText = nameParts.map(p => p[0]).slice(0, 2).join('').toUpperCase();
                initials.innerText = initialsText || '👤';
            }
            
            // Handle Social Links
            const igLink = document.getElementById('modalIgLink');
            const liLink = document.getElementById('modalLiLink');
            const noSocialText = document.getElementById('noSocialText');
            
            let hasSocial = false;
            
            if (instagram) {
                igLink.href = instagram;
                igLink.classList.remove('hidden');
                hasSocial = true;
            } else {
                igLink.classList.add('hidden');
            }
            
            if (linkedin) {
                liLink.href = linkedin;
                liLink.classList.remove('hidden');
                hasSocial = true;
            } else {
                liLink.classList.add('hidden');
            }
            
            if (!hasSocial) {
                noSocialText.classList.remove('hidden');
            } else {
                noSocialText.classList.add('hidden');
            }
            
            // Show modal with animation
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            // Trigger browser reflow for transitions
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
                container.classList.remove('scale-95', 'opacity-0');
                container.classList.add('scale-100', 'opacity-100');
            }, 10);
            
            // Close on background click
            modal.onclick = function(e) {
                if (e.target === modal) {
                    closeSpeakerModal();
                }
            };
        }
        
        function closeSpeakerModal() {
            const modal = document.getElementById('speakerDetailModal');
            const container = modal.querySelector('.transform');
            
            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0');
            container.classList.remove('scale-100', 'opacity-100');
            container.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }
    </script>

</body>
</html>
