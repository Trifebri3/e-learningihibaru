@extends('peserta.layouts.app')

@section('title', 'Daftar Presensi Kelas')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('participant.classes.show', $classId) }}" class="text-xs font-bold text-slate-500 hover:text-slate-900 mb-2 inline-flex items-center gap-1 transition">
            &larr; Kembali ke Kelas
        </a>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-2">Daftar Sesi Presensi</h1>
        <p class="mt-1 text-sm text-slate-500">Daftar kehadiran untuk seluruh sesi di kelas ini.</p>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 mb-6 shadow-sm">
        <form action="{{ url()->current() }}" method="GET" class="flex flex-col sm:flex-row items-center gap-4">
            <div class="flex-1 w-full">
                <label for="q" class="block text-xs font-bold text-slate-700 mb-1.5 font-sans">Cari Sesi</label>
                <div class="relative">
                    <input type="text" name="q" id="q" value="{{ request('q') }}" placeholder="Ketik judul sesi..." class="w-full pl-9 pr-4 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-slate-400">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="w-full sm:w-40">
                <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">Status</label>
                <select name="status" id="status" class="w-full p-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-slate-400 bg-white">
                    <option value="">Semua Status</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Dibuka</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Ditutup</option>
                </select>
            </div>

            <div class="flex gap-2 self-end w-full sm:w-auto">
                <button type="submit" class="flex-1 sm:flex-initial px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition shadow-sm h-[38px] flex items-center justify-center">
                    Cari
                </button>
                @if(request()->anyFilled(['q', 'status']))
                    <a href="{{ url()->current() }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition border border-slate-200/60 flex items-center justify-center h-[38px]">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if(session('success')) <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 text-emerald-700 font-bold text-sm">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 text-red-700 font-bold text-sm">{{ session('error') }}</div> @endif

    <!-- Attendance Sesi List -->
    <div class="space-y-4">
        @forelse($attendances as $att)
            @php
                $now = now();
                $isOpen = $att->is_open;
                $isUpcoming = $now->lessThan($att->open_time);
                $isExpired = $now->greaterThan($att->close_time);
                $hasRecord = $att->records->isNotEmpty();
            @endphp
            <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-sm hover:border-slate-300 transition duration-150 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div class="space-y-1">
                    <h3 class="font-extrabold text-sm text-slate-900">{{ $att->title }}</h3>
                    <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                        <span>Jadwal: {{ \Carbon\Carbon::parse($att->open_time)->format('d M, H:i') }} WIB ({{ $att->duration_minutes }} Min)</span>
                        <span>&bull;</span>
                        <span>Tipe: 
                            @if($att->type === 'click') Click
                            @elseif($att->type === 'token') Token
                            @else Form
                            @endif
                        </span>
                        @if(is_array($att->form_schema) && count($att->form_schema) > 0)
                            <span class="px-1.5 py-0.5 bg-indigo-50 text-indigo-700 border border-indigo-200 text-[9px] font-extrabold rounded">+ Formulir</span>
                        @endif
                    </div>
                </div>

                <div class="w-full md:w-auto shrink-0">
                    @if($hasRecord)
                        <span class="px-4 py-2 block text-center bg-slate-50 text-slate-550 text-xs font-bold rounded-xl border border-slate-200/80">
                            Sudah Hadir
                        </span>
                    @else
                        @if($isUpcoming)
                            <span class="px-4 py-2 block text-center bg-slate-50 text-slate-400 text-xs font-bold rounded-xl border border-slate-100">
                                Belum Dibuka
                            </span>
                        @elseif($isExpired)
                            <span class="px-4 py-2 block text-center bg-amber-50 text-amber-700 text-xs font-bold rounded-xl border border-amber-200/30">
                                Terlewat
                            </span>
                        @else
                            @if($att->type === 'form' || ($att->type === 'token' && is_array($att->form_schema) && count($att->form_schema) > 0))
                                <a href="{{ route('participant.attendances.showForm', $att->id) }}" class="px-5 py-2.5 block text-center bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition shadow-md">
                                    Isi Formulir
                                </a>
                            @elseif($att->type === 'token')
                                <form action="{{ route('participant.attendances.submit', $att->id) }}" method="POST" class="flex gap-2 w-full">
                                    @csrf
                                    <input type="text" name="token" placeholder="Token..." class="border border-slate-200 rounded-xl px-3 text-xs w-28 focus:outline-none focus:border-slate-400 text-center" required>
                                    <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl shadow transition">
                                        Kirim
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('participant.attendances.submit', $att->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl shadow transition">
                                        Konfirmasi Kehadiran
                                    </button>
                                </form>
                            @endif
                        @endif
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl border border-slate-200 p-8 text-center text-slate-500 font-medium">
                Tidak ada sesi presensi yang cocok.
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $attendances->links() }}
    </div>
</div>
@endsection
