@extends('adminprogram.layouts.app')
@section('title', 'Penilaian Ujian: ' . $quiz->title)

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <a href="{{ route('adminprogram.classes.quizzes.index', $courseClass->id) }}" class="text-sm font-bold text-blue-600 hover:text-blue-800 mb-2 inline-block">&larr; Kembali ke Daftar Kuis</a>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Panel Koreksi & Rekap Ujian</h1>
            <p class="mt-1 text-sm text-slate-600">Modul: <span class="font-bold text-slate-900">{{ $quiz->title }}</span></p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('adminprogram.classes.quizzes.export_pdf', [$courseClass->id, $quiz->id]) }}" target="_blank" class="px-4 py-2 bg-rose-50 text-rose-600 border border-rose-200 text-sm font-bold rounded-xl hover:bg-rose-100 transition shadow-sm flex items-center">
                PDF
            </a>
            <a href="{{ route('adminprogram.classes.quizzes.export_excel', [$courseClass->id, $quiz->id]) }}" class="px-4 py-2 bg-emerald-50 text-emerald-700 border border-emerald-200 text-sm font-bold rounded-xl hover:bg-emerald-100 transition shadow-sm flex items-center">
                Excel (CSV)
            </a>
        </div>
    </div>

    @if(session('success')) <div class="mb-4 bg-emerald-50 border-l-4 border-emerald-500 p-4 text-emerald-700 font-bold text-sm rounded-xl shadow-sm">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 text-red-700 font-bold text-sm rounded-xl shadow-sm">{{ session('error') }}</div> @endif

    <!-- FILTER & SORT PANEL -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 mb-6 shadow-sm">
        <form method="GET" action="{{ request()->url() }}" class="flex flex-col md:flex-row gap-4 items-end justify-between">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 w-full">
                <!-- Search -->
                <div>
                    <label for="search" class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1.5">Cari Peserta</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari nama atau NIP..." 
                           class="w-full px-3.5 py-2 border border-slate-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500 transition-all">
                </div>

                <!-- Status Filter -->
                <div>
                    <label for="status" class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1.5">Status Ujian</label>
                    <select name="status" id="status" class="w-full px-3 py-2 border border-slate-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500 bg-white transition-all">
                        <option value="">Semua Status</option>
                        <option value="passed" {{ request('status') === 'passed' ? 'selected' : '' }}>LULUS</option>
                        <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>TIDAK LULUS</option>
                        <option value="needs_grading" {{ request('status') === 'needs_grading' ? 'selected' : '' }}>MENUNGGU KOREKSI</option>
                        <option value="belum_mengerjakan" {{ request('status') === 'belum_mengerjakan' ? 'selected' : '' }}>BELUM UJIAN</option>
                    </select>
                </div>

                <!-- Sorting -->
                <div>
                    <label for="sort_by" class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1.5">Urutkan</label>
                    <select name="sort_by" id="sort_by" class="w-full px-3 py-2 border border-slate-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500 bg-white transition-all">
                        <option value="name_asc" {{ request('sort_by') === 'name_asc' ? 'selected' : '' }}>Nama (A-Z)</option>
                        <option value="name_desc" {{ request('sort_by') === 'name_desc' ? 'selected' : '' }}>Nama (Z-A)</option>
                        <option value="score_desc" {{ request('sort_by') === 'score_desc' ? 'selected' : '' }}>Skor Tertinggi</option>
                        <option value="score_asc" {{ request('sort_by') === 'score_asc' ? 'selected' : '' }}>Skor Terendah</option>
                        <option value="attempts_desc" {{ request('sort_by') === 'attempts_desc' ? 'selected' : '' }}>Percobaan Terbanyak</option>
                        <option value="attempts_asc" {{ request('sort_by') === 'attempts_asc' ? 'selected' : '' }}>Percobaan Tersedikit</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-2 w-full md:w-auto mt-2 md:mt-0">
                <button type="submit" class="w-full md:w-auto px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-md transition-all">
                    Terapkan
                </button>
                <a href="{{ request()->url() }}" class="w-full md:w-auto px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-all text-center flex items-center justify-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase">Peserta</th>
                        <th class="px-6 py-4 text-center text-xs font-extrabold text-slate-500 uppercase">Status & Skor Tertinggi</th>
                        <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase w-1/2">Koreksi Esai (Jika Ada)</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @forelse($recapData as $data)
                    <tr class="hover:bg-slate-50 transition">

                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-bold text-slate-900 text-sm">{{ $data['name'] }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">NIP: {{ $data['nip'] ?? '-' }}</div>
                            <div class="text-[10px] text-slate-400 mt-2">Dikerjakan: {{ $data['attempt_count'] }} kali</div>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($data['status'] === 'passed')
                                <span class="px-2 py-1 rounded text-xs font-bold bg-emerald-100 text-emerald-700 block mb-2">LULUS</span>
                            @elseif($data['status'] === 'failed')
                                <span class="px-2 py-1 rounded text-xs font-bold bg-red-100 text-red-700 block mb-2">TIDAK LULUS</span>
                            @elseif($data['status'] === 'needs_grading')
                                <span class="px-2 py-1 rounded text-xs font-bold bg-amber-100 text-amber-700 block mb-2 animate-pulse">MENUNGGU KOREKSI</span>
                            @else
                                <span class="px-2 py-1 rounded text-xs font-bold bg-slate-100 text-slate-500 block mb-2">BELUM UJIAN</span>
                            @endif

                            <span class="text-3xl font-extrabold text-slate-900">{{ $data['best_score'] }}</span>
                        </td>

                        <td class="px-6 py-4">
                            @if($data['needs_grading'])
                                @php
                                    // Ambil attempt terakhir yang butuh dikoreksi
                                    $attemptToGrade = $data['attempts_collection']->where('status', 'needs_grading')->first();
                                @endphp

                                <form action="{{ route('adminprogram.classes.quizzes.store_score', [$courseClass->id, $quiz->id, $attemptToGrade->id]) }}" method="POST" class="bg-amber-50 p-4 rounded-lg border border-amber-200 shadow-inner">
                                    @csrf
                                    <div class="text-xs font-bold text-amber-900 mb-3 border-b border-amber-200 pb-2">Peserta menjawab Esai. Berikan bobot nilai:</div>

                                    <div class="space-y-4">
                                        @foreach($quiz->questions_schema as $q)
                                            @if($q['type'] === 'essay')
                                                @php
                                                    // Ambil jawaban spesifik user untuk soal ID ini
                                                    $userAnswer = $attemptToGrade->answers_data[$q['id']] ?? null;
                                                @endphp
                                                <div class="bg-white p-3 border border-amber-100 rounded shadow-sm">
                                                    <div class="text-[10px] font-bold text-slate-400 mb-1">SOAL (Bobot Maks: {{ $q['weight'] }})</div>
                                                    <div class="text-xs font-bold text-slate-800 mb-2">{{ $q['question'] }}</div>

                                                    <div class="text-[10px] font-bold text-slate-400 mb-1 mt-3 border-t border-slate-100 pt-2">JAWABAN PESERTA:</div>
                                                    <div class="text-sm text-slate-600 bg-slate-50 p-2 rounded mb-3 italic">
                                                        "{{ $userAnswer['answer'] ?? 'Peserta mengosongkan jawaban ini.' }}"
                                                    </div>

                                                    <div class="flex items-center justify-end gap-2">
                                                        <label class="text-xs font-bold text-amber-700">Input Nilai (0 - {{ $q['weight'] }}):</label>
                                                        <input type="number" name="scores[{{ $q['id'] }}]" value="{{ $userAnswer['earned_score'] ?? 0 }}" min="0" max="{{ $q['weight'] }}" step="0.1" required class="w-20 px-2 py-1 text-center font-bold border border-amber-300 rounded focus:ring-amber-500">
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                    <div class="mt-4 flex justify-end">
                                        <button type="submit" class="px-4 py-2 bg-amber-600 text-white text-xs font-bold rounded shadow hover:bg-amber-700 transition">Simpan Skor Esai</button>
                                    </div>
                                </form>
                            @else
                                <div class="text-xs text-slate-400 italic">Tidak ada esai yang perlu dikoreksi. Sistem auto-grade telah menghitung Pilihan Ganda.</div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-slate-500">Belum ada data peserta.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($recapData->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $recapData->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
