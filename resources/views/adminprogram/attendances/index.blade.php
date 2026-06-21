@extends('adminprogram.layouts.app')

@section('title', 'Presensi Kelas: ' . $courseClass->title)

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <a href="{{ route('adminprogram.classes.index') }}" class="text-sm font-bold text-blue-600 hover:text-blue-800 mb-2 inline-block">&larr; Kembali ke Daftar Kelas</a>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Manajemen Presensi</h1>
            <p class="mt-1 text-sm text-slate-600">Kelas: <span class="font-bold">{{ $courseClass->title }}</span></p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('adminprogram.classes.attendances.pdf', $courseClass->id) }}" target="_blank" class="px-4 py-2.5 bg-rose-50 text-rose-600 border border-rose-200 text-sm font-bold rounded-xl hover:bg-rose-100 transition shadow-sm flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                PDF
            </a>

            <a href="{{ route('adminprogram.classes.attendances.excel', $courseClass->id) }}" class="px-4 py-2.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-sm font-bold rounded-xl hover:bg-emerald-100 transition shadow-sm flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Excel (CSV)
            </a>

            <a href="{{ route('adminprogram.classes.attendances.create', $courseClass->id) }}" class="px-5 py-2.5 bg-slate-900 text-white text-sm font-bold rounded-xl shadow hover:bg-slate-800 transition flex items-center">
                + Buat Sesi Baru
            </a>
        </div>
    </div>

    @if(session('success')) <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 text-emerald-700 font-bold text-sm">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 text-red-700 font-bold text-sm">{{ session('error') }}</div> @endif

    <!-- Search and Filter Form -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 mb-6 shadow-sm">
        <form action="{{ url()->current() }}" method="GET" class="flex flex-col md:flex-row md:items-end gap-4">
            <div class="flex-1">
                <label for="q" class="block text-xs font-bold text-slate-700 mb-1.5">Cari Sesi Presensi</label>
                <div class="relative">
                    <input type="text" name="q" id="q" value="{{ request('q') }}" placeholder="Ketik judul sesi..." class="w-full pl-9 pr-4 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-slate-400">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>
            </div>
            
            <div class="w-full md:w-48">
                <label for="type" class="block text-xs font-bold text-slate-700 mb-1.5">Tipe Presensi</label>
                <select name="type" id="type" class="w-full p-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-slate-400 bg-white">
                    <option value="">Semua Tipe</option>
                    <option value="click" {{ request('type') === 'click' ? 'selected' : '' }}>Klik Langsung</option>
                    <option value="token" {{ request('type') === 'token' ? 'selected' : '' }}>Gunakan Token</option>
                    <option value="form" {{ request('type') === 'form' ? 'selected' : '' }}>Isi Formulir</option>
                </select>
            </div>

            <div class="w-full md:w-48">
                <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">Status Sesi</label>
                <select name="status" id="status" class="w-full p-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-slate-400 bg-white">
                    <option value="">Semua Status</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Dibuka</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Ditutup</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition shadow-sm h-[38px] flex items-center justify-center">
                    Cari
                </button>
                @if(request()->anyFilled(['q', 'type', 'status']))
                    <a href="{{ url()->current() }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition border border-slate-200/60 flex items-center justify-center h-[38px]">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase tracking-wider">Judul Sesi</th>
                        <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase tracking-wider">Jadwal & Status</th>
                        <th class="px-6 py-4 text-center text-xs font-extrabold text-slate-500 uppercase tracking-wider">Tipe</th>
                        <th class="px-6 py-4 text-center text-xs font-extrabold text-slate-500 uppercase tracking-wider">Hadir</th>
                        <th class="px-6 py-4 text-right text-xs font-extrabold text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @forelse($attendances as $session)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-bold text-slate-900 text-sm">{{ $session->title }}</div>
                            <div class="text-xs text-slate-500 mt-1">Durasi: {{ $session->duration_minutes }} menit</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-slate-900">
                                {{ $session->open_time->format('d M Y, H:i') }}
                            </div>
                            <div class="mt-1">
                                @if($session->is_open)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700 animate-pulse">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span> DIBUKA
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-700">
                                        DITUTUP
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($session->type === 'click')
                                <span class="px-2 py-1 bg-blue-50 text-blue-700 text-xs font-bold rounded border border-blue-200">Klik Langsung</span>
                            @elseif($session->type === 'token')
                                <span class="px-2 py-1 bg-purple-50 text-purple-700 text-xs font-bold rounded border border-purple-200">Token: {{ $session->token_code }}</span>
                            @else
                                <span class="px-2 py-1 bg-amber-50 text-amber-700 text-xs font-bold rounded border border-amber-200">Isi Form</span>
                            @endif

                            @if(is_array($session->form_schema) && count($session->form_schema) > 0)
                                <div class="mt-1">
                                    <span class="inline-block px-1.5 py-0.5 bg-indigo-50 text-indigo-700 border border-indigo-200 text-[9px] font-bold rounded">+ Formulir</span>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="font-extrabold text-slate-700">{{ $session->records_count }}</span> <span class="text-xs text-slate-400">Orang</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('adminprogram.classes.attendances.show', [$courseClass->id, $session->id]) }}" class="text-indigo-600 hover:text-indigo-900 mr-3 font-bold">Detail</a>
                            <a href="{{ route('adminprogram.classes.attendances.edit', [$courseClass->id, $session->id]) }}" class="text-blue-600 hover:text-blue-900 mr-3 font-bold">Edit</a>
                            <form action="{{ route('adminprogram.classes.attendances.destroy', [$courseClass->id, $session->id]) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus sesi ini beserta semua data kehadiran pesertanya?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-bold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                            Belum ada sesi presensi yang cocok.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $attendances->links() }}
    </div>
</div>
@endsection
