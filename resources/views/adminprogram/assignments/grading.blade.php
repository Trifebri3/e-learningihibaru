@extends('adminprogram.layouts.app')

@section('title', 'Penilaian Tugas: ' . $assignment->title)

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <div class="mb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <a href="{{ route('adminprogram.classes.assignments.index', $courseClass->id) }}" class="text-sm font-bold text-blue-600 hover:text-blue-800 mb-2 inline-block">&larr; Kembali ke Daftar Tugas</a>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Panel Penilaian (Grading)</h1>
            <p class="mt-1 text-sm text-slate-600">Tugas: <span class="font-bold text-slate-900">{{ $assignment->title }}</span> | Tenggat: <span class="font-bold text-red-600">{{ $assignment->due_date->format('d M Y, H:i') }}</span></p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('adminprogram.classes.assignments.export_pdf', [$courseClass->id, $assignment->id]) }}" target="_blank" class="px-4 py-2 bg-rose-50 text-rose-600 border border-rose-200 text-sm font-bold rounded-xl hover:bg-rose-100 transition shadow-sm flex items-center">
                PDF
            </a>
            <a href="{{ route('adminprogram.classes.assignments.export_excel', [$courseClass->id, $assignment->id]) }}" class="px-4 py-2 bg-emerald-50 text-emerald-700 border border-emerald-200 text-sm font-bold rounded-xl hover:bg-emerald-100 transition shadow-sm flex items-center">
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
                    <label for="status" class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1.5">Status Pengumpulan</label>
                    <select name="status" id="status" class="w-full px-3 py-2 border border-slate-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500 bg-white transition-all">
                        <option value="">Semua Status</option>
                        <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Menunggu Penilaian</option>
                        <option value="graded" {{ request('status') === 'graded' ? 'selected' : '' }}>Selesai Dinilai</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Perlu Revisi</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Belum Mengumpulkan</option>
                    </select>
                </div>

                <!-- Sorting -->
                <div>
                    <label for="sort_by" class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1.5">Urutkan</label>
                    <select name="sort_by" id="sort_by" class="w-full px-3 py-2 border border-slate-250 rounded-xl text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500 bg-white transition-all">
                        <option value="name_asc" {{ request('sort_by') === 'name_asc' ? 'selected' : '' }}>Nama (A-Z)</option>
                        <option value="name_desc" {{ request('sort_by') === 'name_desc' ? 'selected' : '' }}>Nama (Z-A)</option>
                        <option value="score_desc" {{ request('sort_by') === 'score_desc' ? 'selected' : '' }}>Nilai Tertinggi</option>
                        <option value="score_asc" {{ request('sort_by') === 'score_asc' ? 'selected' : '' }}>Nilai Terendah</option>
                        <option value="submitted_desc" {{ request('sort_by') === 'submitted_desc' ? 'selected' : '' }}>Pengumpulan Terbaru</option>
                        <option value="submitted_asc" {{ request('sort_by') === 'submitted_asc' ? 'selected' : '' }}>Pengumpulan Terlama</option>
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
                        <th class="px-6 py-4 text-left text-xs font-extrabold text-slate-500 uppercase">Status & File Jawaban</th>
                        <th class="px-6 py-4 text-right text-xs font-extrabold text-slate-500 uppercase w-1/3">Beri Nilai</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @forelse($gradingData as $data)
                    <tr class="hover:bg-slate-50 transition">

                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-bold text-slate-900 text-sm">{{ $data['name'] }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">NIP: {{ $data['nip'] ?? '-' }}</div>
                        </td>

                        <td class="px-6 py-4">
                            @if($data['has_submitted'])
                                <div class="mb-2 flex items-center gap-2 flex-wrap">
                                    @if($data['status'] === 'submitted')
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-700">MENUNGGU PENILAIAN</span>
                                    @elseif($data['status'] === 'graded')
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700">SELESAI DINILAI</span>
                                    @elseif($data['status'] === 'rejected')
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700">PERLU REVISI</span>
                                    @endif

                                    @if($data['is_late'])
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-700">TERLAMBAT</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-700">TEPAT WAKTU</span>
                                    @endif
                                </div>
                                <div class="text-[10px] text-slate-500 mb-3">Waktu: {{ \Carbon\Carbon::parse($data['submitted_at'])->format('d/m/Y H:i:s') }}</div>

                                <div class="space-y-2">
                                    @if(is_array($data['submitted_data']))
                                        @foreach($data['submitted_data'] as $answer)
                                            <div class="bg-slate-50 p-2 rounded border border-slate-200 text-xs">
                                                <div class="font-bold text-slate-700 mb-1">{{ $answer['label'] ?? 'Jawaban' }}:</div>
                                                @if($answer['type'] === 'file' && isset($answer['file_path']))
                                                    <a href="{{ asset('storage/'.$answer['file_path']) }}" target="_blank" class="text-blue-600 font-bold hover:underline flex items-center">
                                                        📄 Lihat / Download File
                                                    </a>
                                                @elseif($answer['type'] === 'link' && isset($answer['url']))
                                                    <a href="{{ $answer['url'] }}" target="_blank" class="text-purple-600 font-bold hover:underline flex items-center">
                                                        🔗 Buka Tautan
                                                    </a>
                                                @elseif($answer['type'] === 'text' && isset($answer['text']))
                                                    <p class="text-slate-600 whitespace-pre-wrap">{{ $answer['text'] }}</p>
                                                @else
                                                    <span class="text-red-500 italic">Tidak ada lampiran</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    @endif
                                </div>

                            @else
                                <span class="px-2 py-1 rounded text-xs font-bold bg-slate-100 text-slate-500">BELUM MENGUMPULKAN</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 align-top">
                            @if($data['has_submitted'])
                                <form action="{{ route('adminprogram.classes.assignments.store_score', [$courseClass->id, $assignment->id, $data['submission_id']]) }}" method="POST" class="flex flex-col gap-2">
                                    @csrf
                                    <div class="flex items-center gap-2">
                                        <input type="number" name="score" id="score-{{ $data['submission_id'] }}" value="{{ $data['score'] }}" min="0" max="100" placeholder="Nilai" class="w-20 px-2.5 py-1.5 border border-slate-300 rounded-lg text-sm font-bold text-center focus:ring-blue-500">
                                        
                                        <div class="flex gap-1.5">
                                            <button type="submit" name="status" value="graded" onclick="document.getElementById('score-{{ $data['submission_id'] }}').required = true;" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg transition shadow-sm">
                                                Nilai
                                            </button>
                                            <button type="submit" name="status" value="rejected" onclick="document.getElementById('score-{{ $data['submission_id'] }}').required = false;" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-lg transition shadow-sm">
                                                Tolak & Minta Revisi
                                            </button>
                                        </div>
                                    </div>
                                    <textarea name="feedback" rows="2" placeholder="Catatan / Alasan penolakan..." class="w-full px-3 py-1.5 border border-slate-300 rounded-lg text-xs focus:ring-blue-500">{{ $data['feedback'] }}</textarea>

                                    @if($data['status'] === 'graded' && $data['score'] !== null)
                                        <div class="text-[10px] font-bold text-emerald-600 mt-1">✓ Nilai tersimpan: {{ $data['score'] }}</div>
                                    @elseif($data['status'] === 'rejected')
                                        <div class="text-[10px] font-bold text-rose-600 mt-1">❌ Status: Ditolak & diminta revisi</div>
                                    @endif
                                </form>
                            @else
                                <div class="text-center text-xs text-slate-400 italic mt-2">
                                    Tidak bisa dinilai karena belum kumpul.
                                </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-slate-500">
                            Belum ada peserta yang terdaftar di kelas ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($gradingData->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $gradingData->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
