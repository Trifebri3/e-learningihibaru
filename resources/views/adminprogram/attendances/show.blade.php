@extends('adminprogram.layouts.app')

@section('title', 'Detail Presensi: ' . $attendance->title)

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <a href="{{ route('adminprogram.classes.attendances.index', $courseClass->id) }}" class="text-sm font-bold text-blue-600 hover:text-blue-800">&larr; Kembali ke Sesi Presensi</a>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-2">Detail Kehadiran Sesi</h1>
            <p class="mt-1 text-sm text-slate-600">Kelas: <span class="font-bold">{{ $courseClass->title }}</span></p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('adminprogram.classes.attendances.export_pdf', [$courseClass->id, $attendance->id]) }}" target="_blank" class="px-4 py-2.5 bg-rose-50 text-rose-600 border border-rose-200 text-sm font-bold rounded-xl hover:bg-rose-100 transition shadow-sm flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                PDF Sesi
            </a>

            <a href="{{ route('adminprogram.classes.attendances.export_excel', [$courseClass->id, $attendance->id]) }}" class="px-4 py-2.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-sm font-bold rounded-xl hover:bg-emerald-100 transition shadow-sm flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Excel Sesi (CSV)
            </a>
        </div>
    </div>

    <!-- Info Card Sesi -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 mb-8 grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="md:col-span-2">
            <h3 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Judul Sesi Presensi</h3>
            <h2 class="text-xl font-black text-slate-900 mt-1">{{ $attendance->title }}</h2>
            <div class="mt-3 flex flex-wrap gap-2">
                @if($attendance->type === 'click')
                    <span class="px-2.5 py-1 bg-blue-50 text-blue-700 border border-blue-200 text-xs font-bold rounded-lg">Klik Langsung</span>
                @elseif($attendance->type === 'token')
                    <span class="px-2.5 py-1 bg-purple-50 text-purple-700 border border-purple-200 text-xs font-bold rounded-lg font-mono">Token: {{ $attendance->token_code }}</span>
                @else
                    <span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold rounded-lg">Isi Formulir</span>
                @endif

                @if(is_array($attendance->form_schema) && count($attendance->form_schema) > 0)
                    <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs font-bold rounded-lg">+ Formulir Isian</span>
                @endif
            </div>
        </div>
        <div>
            <h3 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Jadwal Dibuka</h3>
            <p class="text-sm font-bold text-slate-800 mt-1.5">{{ $attendance->open_time->format('d M Y, H:i') }}</p>
            <p class="text-xs text-slate-500 mt-1">Durasi: {{ $attendance->duration_minutes }} Menit</p>
        </div>
        <div>
            <h3 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Status Sesi</h3>
            <div class="mt-1.5">
                @if($attendance->is_open)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-700 animate-pulse border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2"></span> DIBUKA
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-red-100 text-red-700 border border-red-200">
                        DITUTUP
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Ringkasan Statistik Kehadiran -->
    @php
        $totalUsers = $participantsData->count();
        $presentCount = $participantsData->filter(fn($p) => $p->record)->count();
        $absentCount = $totalUsers - $presentCount;
        $pct = $totalUsers > 0 ? round(($presentCount / $totalUsers) * 100, 1) : 0;
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Peserta Terdaftar</h4>
            <p class="text-3xl font-black text-slate-900 mt-2">{{ $totalUsers }} <span class="text-sm font-bold text-slate-400">Orang</span></p>
        </div>
        <div class="bg-emerald-50/50 p-5 rounded-2xl border border-emerald-100 shadow-sm">
            <h4 class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Hadir (Sudah Presensi)</h4>
            <p class="text-3xl font-black text-emerald-700 mt-2">{{ $presentCount }} <span class="text-sm font-bold text-emerald-450">Orang</span></p>
        </div>
        <div class="bg-red-50/50 p-5 rounded-2xl border border-red-100 shadow-sm">
            <h4 class="text-xs font-bold text-red-700 uppercase tracking-wider">Alpa (Tidak Presensi)</h4>
            <p class="text-3xl font-black text-red-700 mt-2">{{ $absentCount }} <span class="text-sm font-bold text-red-450">Orang</span></p>
        </div>
        <div class="bg-blue-50/50 p-5 rounded-2xl border border-blue-100 shadow-sm">
            <h4 class="text-xs font-bold text-blue-700 uppercase tracking-wider">Tingkat Kehadiran</h4>
            <p class="text-3xl font-black text-blue-700 mt-2">{{ $pct }}%</p>
        </div>
    </div>

    <!-- Search and Filter Form -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 mb-6 shadow-sm">
        <form action="{{ url()->current() }}" method="GET" class="flex flex-col sm:flex-row items-end gap-4">
            <div class="flex-1 w-full">
                <label for="q" class="block text-xs font-bold text-slate-700 mb-1.5">Cari Peserta</label>
                <div class="relative">
                    <input type="text" name="q" id="q" value="{{ request('q') }}" placeholder="Ketik nama atau nomor induk..." class="w-full pl-9 pr-4 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-slate-400">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>
            </div>
            
            <div class="w-full sm:w-48">
                <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">Status Kehadiran</label>
                <select name="status" id="status" class="w-full p-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-slate-400 bg-white">
                    <option value="">Semua Status</option>
                    <option value="present" {{ request('status') === 'present' ? 'selected' : '' }}>Hadir</option>
                    <option value="absent" {{ request('status') === 'absent' ? 'selected' : '' }}>Alpa</option>
                </select>
            </div>

            <div class="flex gap-2 w-full sm:w-auto">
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

    <!-- Tabel Daftar Kehadiran dan Jawaban Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-200 flex justify-between items-center">
            <h3 class="text-lg font-bold text-slate-900">Daftar Status & Respon Peserta</h3>
            <span class="text-xs text-slate-500 font-semibold font-sans">Menampilkan {{ $participantsData->firstItem() ?? 0 }} - {{ $participantsData->lastItem() ?? 0 }} dari {{ $participantsData->total() }} data</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase tracking-wider w-12">No</th>
                        <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase tracking-wider">Peserta</th>
                        <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase tracking-wider w-40">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase tracking-wider w-48">Waktu Absen</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @forelse($participantsData as $idx => $p)
                    <tr class="hover:bg-slate-50/50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 font-bold">
                            {{ ($participantsData->currentPage() - 1) * $participantsData->perPage() + $loop->iteration }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900 text-sm">{{ $p->name }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">NIP: {{ $p->nip }}</div>

                            <!-- Display Custom Form Responses if available -->
                            @if($p->record && is_array($p->record->form_responses) && is_array($attendance->form_schema))
                                <div class="mt-3 space-y-2 bg-slate-50/80 p-3 rounded-xl border border-slate-200 max-w-xl">
                                    <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider border-b border-slate-200/60 pb-1 mb-1.5 flex items-center gap-1">
                                        📝 Respon Formulir Isian
                                    </div>
                                    @foreach($attendance->form_schema as $sIdx => $field)
                                        <div class="text-xs">
                                            <div class="font-extrabold text-slate-600">{{ $field['question'] ?? $field['label'] ?? '' }}</div>
                                            <div class="text-slate-800 mt-1 bg-white px-2.5 py-1.5 rounded-lg border border-slate-200 font-medium leading-relaxed">
                                                {{ $p->record->form_responses[$sIdx] ?? '(tidak diisi)' }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($p->record)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    HADIR
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-extrabold bg-red-50 text-red-700 border border-red-200">
                                    ALPA
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 font-medium">
                            @if($p->record && $p->record->submitted_at)
                                {{ \Carbon\Carbon::parse($p->record->submitted_at)->format('d M Y, H:i') }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-500 font-medium">
                            Tidak ada data peserta yang cocok.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Pagination Links -->
        @if($participantsData->hasPages())
            <div class="p-6 border-t border-slate-100 bg-slate-50/50">
                {{ $participantsData->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
