@extends('superadmin.layouts.app')

@section('title', 'Manajemen Seluruh Pengaduan')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-6">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-slate-200 dark:border-zinc-800 pb-4 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-zinc-100">Pusat Pengaduan LMS</h1>
            <p class="text-sm text-slate-500 mt-1">Daftar keluhan peserta dari seluruh sistem (IT, Program, dan Umum).</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('superadmin.complaints.export_pdf') }}" 
               class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-rose-650 hover:bg-rose-750 text-white font-black rounded-xl text-xs uppercase tracking-wider shadow-sm transition active:scale-[0.98]">
                📄 Ekspor PDF
            </a>
            <a href="{{ route('superadmin.complaints.export_csv') }}" 
               class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-emerald-650 hover:bg-emerald-750 text-white font-black rounded-xl text-xs uppercase tracking-wider shadow-sm transition active:scale-[0.98]">
                📊 Ekspor CSV
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold p-4 rounded-xl text-sm shadow-sm">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-3xl overflow-hidden shadow-sm">
        @if($complaints->isEmpty())
            <div class="text-center p-12">
                <p class="text-slate-400 font-bold">Tidak ada laporan pengaduan masuk saat ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-xs uppercase font-extrabold">
                            <th class="py-4 px-6 w-16 text-center">No</th>
                            <th class="py-4 px-6">Pengirim</th>
                            <th class="py-4 px-6">Tipe</th>
                            <th class="py-4 px-6">Program / Subjek</th>
                            <th class="py-4 px-6">Tanggal Masuk</th>
                            <th class="py-4 px-6 text-center">Status</th>
                            <th class="py-4 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($complaints as $index => $c)
                            <tr class="hover:bg-slate-50 transition duration-150">
                                <td class="py-4 px-6 font-bold text-slate-900 text-center">{{ $index + 1 }}</td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-slate-900">{{ $c->user_name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $c->user_email }}</div>
                                    @if($c->user_nip)
                                        <div class="text-[10px] text-blue-650 font-bold mt-0.5">NIP: {{ $c->user_nip }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-2 py-0.5 text-[10px] font-black rounded-lg border 
                                          {{ $c->type === 'IT' ? 'bg-blue-50 text-blue-700 border-blue-100' : ($c->type === 'PROGRAM' ? 'bg-purple-50 text-purple-700 border-purple-100' : ($c->type === 'PELANGGARAN' ? 'bg-rose-50 text-rose-700 border-rose-100' : 'bg-slate-50 text-slate-700 border-slate-100')) }}">
                                        {{ $c->type }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    @if($c->program_name)
                                        <div class="text-[11px] font-bold text-emerald-700 mb-1">{{ $c->program_name }}</div>
                                    @endif
                                    @if($c->type === 'PELANGGARAN' && $c->offender_name)
                                        <div class="text-[11px] font-semibold text-rose-600 mb-1">Pelaku: <span class="font-extrabold">{{ $c->offender_name }}</span></div>
                                    @endif
                                    <div class="font-medium text-slate-900">{{ $c->subject }}</div>
                                </td>
                                <td class="py-4 px-6 text-slate-500 font-medium">
                                    {{ $c->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="px-2.5 py-1 text-[10px] font-black rounded-lg border
                                        {{ $c->status === 'resolved' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : ($c->status === 'processed' ? 'bg-blue-50 text-blue-700 border-blue-100' : 'bg-amber-50 text-amber-700 border-amber-100') }}">
                                        {{ $c->status === 'resolved' ? 'SELESAI' : ($c->status === 'processed' ? 'DIPROSES' : 'PENDING') }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <a href="{{ route('superadmin.complaints.show', $c->id) }}" 
                                       class="inline-block px-4 py-1.5 bg-slate-900 hover:bg-amber-600 text-white font-bold rounded-lg text-xs transition">
                                        Tinjau
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection
