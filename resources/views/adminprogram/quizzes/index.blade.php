@extends('adminprogram.layouts.app')

@section('title', 'Ujian Kelas: ' . $courseClass->title)

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <a href="{{ route('adminprogram.classes.index') }}" class="text-sm font-bold text-blue-600 hover:text-blue-800 mb-2 inline-block">&larr; Kembali ke Daftar Kelas</a>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Manajemen Ujian & Kuis</h1>
            <p class="mt-1 text-sm text-slate-600">Kelas: <span class="font-bold">{{ $courseClass->title }}</span></p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('adminprogram.classes.quizzes.create', $courseClass->id) }}" class="px-5 py-2.5 bg-slate-900 text-white text-sm font-bold rounded-xl shadow hover:bg-slate-800 transition flex items-center">
                + Buat Modul Ujian Baru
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
                        <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase tracking-wider">Info Modul Ujian</th>
                        <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase tracking-wider">Jadwal & Waktu</th>
                        <th class="px-6 py-4 text-center text-xs font-extrabold text-slate-500 uppercase tracking-wider">Partisipasi</th>
                        <th class="px-6 py-4 text-right text-xs font-extrabold text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @forelse($quizzes as $quiz)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-bold text-slate-900 text-base">{{ $quiz->title }}</div>
                            <div class="text-xs text-slate-500 mt-1 flex gap-2">
                                <span class="bg-slate-100 px-2 py-0.5 rounded text-slate-600 font-medium">
                                    {{ is_array($quiz->questions_schema) ? count($quiz->questions_schema) : 0 }} Soal
                                </span>
                                @if($quiz->passing_grade)
                                    <span class="bg-amber-50 px-2 py-0.5 rounded text-amber-700 font-medium">
                                        KKM: {{ $quiz->passing_grade }}
                                    </span>
                                @endif
                                <span class="bg-blue-50 px-2 py-0.5 rounded text-blue-700 font-medium">
                                    {{ $quiz->max_attempts > 0 ? $quiz->max_attempts . 'x Percobaan' : 'Unlimited' }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-slate-900">
                                {{ $quiz->start_time->format('d/m/Y H:i') }} - {{ $quiz->end_time->format('d/m/Y H:i') }}
                            </div>
                            <div class="mt-1">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                    ⏱️ Durasi: {{ $quiz->duration_minutes }} Menit
                                </span>
                                @if($quiz->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700 ml-1">SEDANG AKTIF</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-700 ml-1">DITUTUP</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="font-extrabold text-slate-900 text-lg">{{ $quiz->attempts_count }}</span>
                            <span class="text-xs text-slate-500 block">Sesi Dikerjakan</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('adminprogram.classes.quizzes.grading', [$courseClass->id, $quiz->id]) }}" class="inline-flex items-center px-3 py-1.5 bg-purple-50 text-purple-700 border border-purple-200 rounded-lg hover:bg-purple-100 transition mr-2 font-bold shadow-sm">
                                Nilai & Rekap
                            </a>

                            <a href="{{ route('adminprogram.classes.quizzes.edit', [$courseClass->id, $quiz->id]) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 border border-blue-200 rounded-lg hover:bg-blue-100 transition mr-2 font-bold shadow-sm">
                                Edit
                            </a>

                            <form action="{{ route('adminprogram.classes.quizzes.destroy', [$courseClass->id, $quiz->id]) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus modul ujian ini? Semua riwayat nilai peserta akan HILANG PERMANEN!');">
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
                            Belum ada modul ujian atau kuis di kelas ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
