@extends('adminprogram.layouts.app')

@section('title', 'Tugas Kelas: ' . $courseClass->title)

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <a href="{{ route('adminprogram.classes.index') }}" class="text-sm font-bold text-blue-600 hover:text-blue-800 mb-2 inline-block">&larr; Kembali ke Daftar Kelas</a>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Manajemen Tugas (Assignments)</h1>
            <p class="mt-1 text-sm text-slate-600">Kelas: <span class="font-bold">{{ $courseClass->title }}</span></p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('adminprogram.classes.assignments.create', $courseClass->id) }}" class="px-5 py-2.5 bg-slate-900 text-white text-sm font-bold rounded-xl shadow hover:bg-slate-800 transition flex items-center">
                + Buat Tugas Baru
            </a>
        </div>
    </div>

    @if(session('success')) <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 text-emerald-700 font-bold text-sm">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 text-red-700 font-bold text-sm">{{ session('error') }}</div> @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase tracking-wider">Info Tugas</th>
                        <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase tracking-wider">Tenggat Waktu</th>
                        <th class="px-6 py-4 text-center text-xs font-extrabold text-slate-500 uppercase tracking-wider">Pengumpulan</th>
                        <th class="px-6 py-4 text-right text-xs font-extrabold text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @forelse($assignments as $assignment)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-bold text-slate-900 text-base">{{ $assignment->title }}</div>
                            <div class="text-xs text-slate-500 mt-1 flex gap-2">
                                <span class="bg-slate-100 px-2 py-0.5 rounded text-slate-600 font-medium">
                                    {{ is_array($assignment->submission_schema) ? count($assignment->submission_schema) : 0 }} Item Diminta
                                </span>
                                @if($assignment->attachment_path)
                                    <span class="bg-blue-50 px-2 py-0.5 rounded text-blue-600 font-medium flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                        Ada Lampiran
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-slate-900">
                                {{ $assignment->due_date->format('d M Y, H:i') }}
                            </div>
                            <div class="mt-1">
                                @if($assignment->is_overdue)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-700">WAKTU HABIS</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700">MASIH DIBUKA</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="font-extrabold text-slate-900 text-lg">{{ $assignment->submissions_count }}</span>
                            <span class="text-xs text-slate-500 block">Peserta Mengumpulkan</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('adminprogram.classes.assignments.grading', [$courseClass->id, $assignment->id]) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 border border-blue-200 rounded-lg hover:bg-blue-100 transition mr-2 font-bold shadow-sm">
                                Beri Nilai
                            </a>
                            <form action="{{ route('adminprogram.classes.assignments.destroy', [$courseClass->id, $assignment->id]) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus tugas ini? Semua nilai dan file jawaban peserta akan terhapus permanen dari server!');">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-white text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition font-bold shadow-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                            Belum ada tugas yang diberikan untuk kelas ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
