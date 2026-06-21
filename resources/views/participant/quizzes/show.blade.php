@extends('peserta.layouts.app')

@section('title', 'Detail Ujian: ' . $quiz->title)

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <div class="mb-6">
        <a href="{{ route('participant.classes.show', $quiz->course_class_id) }}"
           class="text-sm font-bold text-slate-600 hover:text-slate-900 inline-flex items-center gap-1 transition">
            &larr; Kembali ke Kelas
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 p-4 rounded-2xl text-sm text-emerald-800 font-bold shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-rose-50 border border-rose-200 p-4 rounded-2xl text-sm text-rose-800 font-bold shadow-sm animate-bounce">
            {{ session('error') }}
        </div>
    @endif

    @if(session('info'))
        <div class="mb-6 bg-teal-50 border border-teal-200 p-4 rounded-2xl text-sm text-teal-800 font-bold shadow-sm">
            {{ session('info') }}
        </div>
    @endif

    <div class="bg-gradient-to-tr from-emerald-900 to-teal-950 rounded-3xl p-8 md:p-12 shadow-xl mb-8 text-white relative overflow-hidden">
        <div class="relative z-10">
            <span class="text-xs bg-emerald-500/20 text-emerald-300 font-extrabold px-3 py-1 rounded-full border border-emerald-500/30 mb-4 inline-block uppercase tracking-wider">
                Ujian / Kuis Aktif
            </span>

            <h1 class="text-3xl md:text-5xl font-black mb-4 tracking-tight">
                {{ $quiz->title }}
            </h1>

            @if($quiz->description)
                <p class="text-slate-300 text-sm md:text-base max-w-3xl leading-relaxed mb-6">
                    {{ $quiz->description }}
                </p>
            @endif

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-xs font-bold">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-sm">
                    <span class="text-slate-400 block mb-1">DURASI</span>
                    <span class="text-sm text-white">{{ $quiz->duration_minutes }} Menit</span>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-sm">
                    <span class="text-slate-400 block mb-1">PASSING GRADE</span>
                    <span class="text-sm text-white">{{ $quiz->passing_grade ?? 'Tidak Ada KKM' }}</span>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-sm">
                    <span class="text-slate-400 block mb-1">MAKS PERCOBAAN</span>
                    <span class="text-sm text-white">
                        {{ $quiz->max_attempts == 0 ? 'Tak Terbatas' : $quiz->max_attempts . ' Kali' }}
                    </span>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-sm">
                    <span class="text-slate-400 block mb-1">SISA KESEMPATAN</span>
                    <span class="text-sm text-white">{{ $remainingAttempts }}</span>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-2 text-xs bg-white/5 border border-white/10 px-4 py-2.5 rounded-xl backdrop-blur-sm w-fit">
                <span class="text-emerald-300">Periode Akses:</span>
                <span class="text-slate-200">
                    {{ \Carbon\Carbon::parse($quiz->start_time)->format('d M Y, H:i') }} - {{ \Carbon\Carbon::parse($quiz->end_time)->format('d M Y, H:i') }}
                </span>
            </div>
        </div>

        <div class="absolute right-0 bottom-0 w-72 h-72 bg-emerald-600/10 rounded-full blur-3xl -mr-20 -mb-20"></div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 p-6 md:p-8 shadow-sm mb-8 flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
            <h3 class="text-sm font-extrabold text-slate-800 mb-1">Status Keikutsertaan Anda</h3>
            <p class="text-xs text-slate-500">Mulai atau lanjutkan percobaan pengerjaan Anda. Harap pastikan koneksi stabil.</p>
        </div>

        <div>
            @if($activeAttempt && !$activeAttempt->is_time_up)
                <a href="{{ route('participant.quizzes.attempt', [$quiz->id, $activeAttempt->id]) }}"
                   class="inline-block px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl shadow-lg hover:shadow-xl transition-all text-sm active:scale-[0.98]">
                    Lanjutkan Percobaan #{{ $activeAttempt->attempt_number }}
                </a>
            @else
                @if(!$isActive)
                    <button disabled
                            class="px-8 py-3 bg-slate-200 text-slate-400 font-extrabold rounded-xl text-sm cursor-not-allowed border border-slate-300">
                        Ujian Sedang Ditutup
                    </button>
                @elseif($quiz->max_attempts > 0 && $attempts->count() >= $quiz->max_attempts)
                    <button disabled
                            class="px-8 py-3 bg-slate-200 text-slate-400 font-extrabold rounded-xl text-sm cursor-not-allowed border border-slate-300">
                        Batas Percobaan Habis
                    </button>
                @else
                    <form action="{{ route('participant.quizzes.startAttempt', $quiz->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl shadow-lg hover:shadow-xl transition-all text-sm active:scale-[0.98]">
                            Mulai Ujian Baru
                        </button>
                    </form>
                @endif
            @endif
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 p-6 md:p-8 shadow-sm">
        <h2 class="text-lg font-black text-slate-900 mb-4">Riwayat Percobaan</h2>

        @if($attempts->isEmpty())
            <p class="text-sm text-slate-500 italic py-4">Belum ada percobaan pengerjaan.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 text-xs uppercase font-extrabold">
                            <th class="pb-3 pr-2">Percobaan</th>
                            <th class="pb-3 pr-2">Mulai</th>
                            <th class="pb-3 pr-2">Selesai</th>
                            <th class="pb-3 pr-2 text-center">Skor</th>
                            <th class="pb-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($attempts as $attempt)
                            <tr>
                                <td class="py-3 font-bold text-slate-900">#{{ $attempt->attempt_number }}</td>
                                <td class="py-3 text-slate-500 pr-2">{{ $attempt->started_at->format('d M, H:i') }}</td>
                                <td class="py-3 text-slate-500 pr-2">
                                    {{ $attempt->finished_at ? $attempt->finished_at->format('d M, H:i') : '-' }}
                                </td>
                                <td class="py-3 text-center font-extrabold text-slate-900 pr-2">
                                    {{ $attempt->finished_at ? $attempt->total_score : 'Belum Selesai' }}
                                </td>
                                <td class="py-3">
                                    @if($attempt->status === 'in_progress')
                                        @if($attempt->is_time_up)
                                            <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-[10px] font-black rounded-lg border border-slate-200 uppercase tracking-wider">
                                                Waktu Habis (Proses Auto-Grade)
                                            </span>
                                        @else
                                            <a href="{{ route('participant.quizzes.attempt', [$quiz->id, $attempt->id]) }}"
                                               class="px-2.5 py-1 bg-amber-100 text-amber-700 hover:bg-amber-200 text-[10px] font-black rounded-lg border border-amber-200 transition uppercase tracking-wider">
                                                Sedang Berjalan &rarr;
                                            </a>
                                        @endif
                                    @elseif($attempt->status === 'passed')
                                        <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-black rounded-lg border border-emerald-200 uppercase tracking-wider">
                                            LULUS
                                        </span>
                                    @elseif($attempt->status === 'failed')
                                        <span class="px-2.5 py-1 bg-rose-100 text-rose-700 text-[10px] font-black rounded-lg border border-rose-200 uppercase tracking-wider">
                                            TIDAK LULUS
                                        </span>
                                    @elseif($attempt->status === 'needs_grading')
                                        <span class="px-2.5 py-1 bg-teal-100 text-teal-700 text-[10px] font-black rounded-lg border border-teal-200 uppercase tracking-wider">
                                            Menunggu Penilaian Esai
                                        </span>
                                    @elseif($attempt->status === 'completed')
                                        <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-[10px] font-black rounded-lg border border-blue-200 uppercase tracking-wider">
                                            Selesai
                                        </span>
                                    @endif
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
