@extends('adminprogram.layouts.app')

@section('title', 'Tanggapan Evaluasi')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Back -->
    <!-- Breadcrumb & Back and Export buttons -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <a href="{{ route('adminprogram.evaluations.index') }}" class="text-xs font-black text-emerald-600 dark:text-emerald-400 hover:underline uppercase tracking-wider">&larr; Kembali ke List</a>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('adminprogram.evaluations.export_pdf', $evaluation->id) }}" target="_blank" class="px-3.5 py-2 bg-rose-50 text-rose-600 dark:bg-rose-950/20 dark:text-rose-455 border border-rose-200 dark:border-rose-900/30 text-xs font-bold rounded-xl hover:bg-rose-100 dark:hover:bg-rose-900/20 transition shadow-sm flex items-center">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Unduh PDF
            </a>
            <a href="{{ route('adminprogram.evaluations.export_excel', $evaluation->id) }}" class="px-3.5 py-2 bg-emerald-50 text-emerald-700 dark:bg-emerald-950/20 dark:text-emerald-455 border border-emerald-200 dark:border-emerald-900/30 text-xs font-bold rounded-xl hover:bg-emerald-100 dark:hover:bg-emerald-900/20 transition shadow-sm flex items-center">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Unduh Excel (CSV)
            </a>
        </div>
    </div>

    <!-- Title and Metadata -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-zinc-100 dark:border-zinc-800 pb-4">
        <div>
            <h1 class="text-2xl font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight">Hasil Respon: {{ $evaluation->title }}</h1>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 font-medium">Tanggapan saat ini terikat pada: <span class="font-extrabold text-zinc-700 dark:text-zinc-300">{{ $evaluation->getTargetName() }}</span></p>
        </div>
        <div class="bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-100 dark:border-emerald-900/40 rounded-2xl px-6 py-4 flex items-center gap-3">
            <span class="text-2xl">📊</span>
            <div>
                <span class="text-[9px] font-black text-emerald-800 dark:text-emerald-400 uppercase tracking-widest block">Total Tanggapan</span>
                <span class="text-2xl font-black text-emerald-700 dark:text-emerald-300">{{ $totalResponses }}</span>
            </div>
        </div>
    </div>

    <!-- Tabs header -->
    <div class="flex items-center border-b border-zinc-200 dark:border-zinc-800 gap-6 text-sm">
        <button onclick="switchTab('analytics')" id="tab-btn-analytics" 
                class="pb-3 border-b-2 border-emerald-600 font-black text-emerald-755 dark:text-emerald-400 transition-all">
            📊 Ringkasan Analitik
        </button>
        <button onclick="switchTab('respondents')" id="tab-btn-respondents" 
                class="pb-3 border-b-2 border-transparent font-bold text-zinc-450 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-300 transition-all">
            👥 Daftar Responden ({{ $evaluation->responses->count() }})
        </button>
    </div>

    <!-- TAB 1: ANALYTICS SUMMARY -->
    <div id="tab-content-analytics" class="space-y-6">
        @if($totalResponses > 0)
            <div class="grid grid-cols-1 gap-6">
                @foreach($evaluation->questions as $question)
                    @php
                        $analytic = $analytics[$question->id] ?? null;
                    @endphp
                    @if($analytic)
                        <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm p-6 space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="text-[9px] font-black uppercase bg-zinc-150 dark:bg-zinc-800 px-2 py-0.5 rounded text-zinc-500 dark:text-zinc-400">
                                    @if($question->question_type === 'scale') Skala rating
                                    @elseif($question->question_type === 'text') Jawaban bebas
                                    @elseif($question->question_type === 'single_choice') Pilihan ganda
                                    @elseif($question->question_type === 'multiple_choice') Kotak centang
                                    @endif
                                </span>
                            </div>
                            <h3 class="font-extrabold text-sm text-zinc-900 dark:text-zinc-150 leading-snug">
                                {{ $question->question_text }}
                            </h3>

                            <!-- Render Analytics based on question type -->
                            @if($question->question_type === 'scale')
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                                    <!-- Averages display -->
                                    <div class="md:col-span-4 text-center p-4 bg-zinc-50 dark:bg-zinc-950/40 border border-zinc-150 dark:border-zinc-850 rounded-2xl">
                                        <span class="text-[10px] font-black text-zinc-400 uppercase tracking-widest block">Rata-rata Rating</span>
                                        <span class="text-4xl font-black text-emerald-600 dark:text-emerald-450 mt-1 block">{{ $analytic['average'] }}</span>
                                        <span class="text-[10px] text-zinc-400 font-bold block mt-1">Skala {{ $question->options['min'] ?? 1 }} s/d {{ $question->options['max'] ?? 5 }}</span>
                                    </div>
                                    <!-- Distribution bars -->
                                    <div class="md:col-span-8 space-y-2">
                                        @foreach($analytic['distribution'] as $val => $count)
                                            @php
                                                $pct = $totalResponses > 0 ? round(($count / $totalResponses) * 100) : 0;
                                            @endphp
                                            <div class="flex items-center gap-3 text-xs font-bold text-zinc-600 dark:text-zinc-450">
                                                <span class="w-6 text-right">{{ $val }}</span>
                                                <div class="flex-grow h-2.5 bg-zinc-100 dark:bg-zinc-800 rounded-full overflow-hidden">
                                                    <div class="h-full bg-emerald-600 dark:bg-emerald-500 rounded-full" style="width: {{ $pct }}%"></div>
                                                </div>
                                                <span class="w-12 text-zinc-500">{{ $count }} ({{ $pct }}%)</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                            @elseif($question->question_type === 'text')
                                <div class="space-y-2 max-h-60 overflow-y-auto pr-1">
                                    @forelse($analytic['answers'] as $ans)
                                        <div class="p-3 bg-zinc-50 dark:bg-zinc-950/30 border border-zinc-100 dark:border-zinc-850 rounded-2xl text-xs font-semibold text-zinc-755 dark:text-zinc-350 leading-relaxed">
                                            "{!! nl2br(e($ans)) !!}"
                                        </div>
                                    @empty
                                        <p class="text-xs text-zinc-400 italic font-medium">Belum ada jawaban tekstual.</p>
                                    @endforelse
                                </div>

                            @elseif($question->question_type === 'single_choice' || $question->question_type === 'multiple_choice')
                                <div class="space-y-3">
                                    @foreach($analytic['frequency'] as $opt => $count)
                                        @php
                                            // count total checks/selections for percentage denominator
                                            $totalSelections = array_sum($analytic['frequency']);
                                            $pct = $totalSelections > 0 ? round(($count / $totalResponses) * 100) : 0;
                                        @endphp
                                        <div class="space-y-1">
                                            <div class="flex justify-between items-center text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                <span>{{ $opt }}</span>
                                                <span>{{ $count }} kali ({{ $pct }}%)</span>
                                            </div>
                                            <div class="h-2 bg-zinc-100 dark:bg-zinc-800 rounded-full overflow-hidden">
                                                <div class="h-full bg-emerald-600 dark:bg-emerald-500 rounded-full" style="width: {{ $pct }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <div class="py-16 text-center border-2 border-dashed border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 rounded-3xl">
                <p class="text-zinc-400 dark:text-zinc-500 font-bold italic">Belum ada peserta yang mengisi tanggapan untuk evaluasi ini.</p>
            </div>
        @endif
    </div>

    <!-- TAB 2: RESPONDENTS LIST -->
    <div id="tab-content-respondents" class="hidden space-y-6">
        <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-zinc-100 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950/20 text-zinc-400 dark:text-zinc-500">
                            <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider">Nama Peserta</th>
                            <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider">NIP / Email</th>
                            <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider">Waktu Submit</th>
                            <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800/50">
                        @forelse($evaluation->responses as $response)
                            @php
                                $participant = $participantsMap[$response->user_id] ?? null;
                                $name = $participant->name ?? 'Peserta #' . $response->user_id;
                                $email = $participant->email ?? '';
                                $nip = $participant->nip ?? $participant->nomor_induk ?? $participant->nomor_induk_pegawai ?? $participant->username ?? '-';
                            @endphp
                            <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-950/10 transition-colors">
                                <td class="px-6 py-4 font-extrabold text-zinc-900 dark:text-zinc-100 text-sm">
                                    {{ $name }}
                                </td>
                                <td class="px-6 py-4 text-xs font-semibold text-zinc-500">
                                    NIP: {{ $nip }} <br>
                                    <span class="text-[10px] text-zinc-400">{{ $email }}</span>
                                </td>
                                <td class="px-6 py-4 text-xs font-bold text-zinc-500">
                                    {{ $response->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button onclick="toggleDetails('details-{{ $response->id }}')" 
                                            class="px-3 py-1.5 bg-zinc-100 hover:bg-emerald-50 text-zinc-700 hover:text-emerald-700 dark:bg-zinc-800 dark:hover:bg-emerald-950/30 dark:text-zinc-300 dark:hover:text-emerald-400 font-black text-[10px] uppercase tracking-wider rounded-xl transition-all shadow-sm">
                                        👁️ Detail Jawaban
                                    </button>
                                </td>
                            </tr>
                            <!-- Collapsible Answer Details row -->
                            <tr id="details-{{ $response->id }}" class="hidden bg-zinc-50/30 dark:bg-zinc-950/20">
                                <td colspan="4" class="px-6 py-4">
                                    <div class="p-5 bg-white dark:bg-zinc-900 border border-zinc-150 dark:border-zinc-850 rounded-2xl max-w-3xl space-y-4 shadow-inner">
                                        <h4 class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400 border-b border-zinc-100 dark:border-zinc-800 pb-2">Rincian Jawaban: {{ $name }}</h4>
                                        <div class="space-y-4">
                                            @foreach($evaluation->questions as $question)
                                                @php
                                                    $answer = $response->answers->firstWhere('evaluation_question_id', $question->id);
                                                    $ansVal = $answer ? $answer->answer_value : null;
                                                @endphp
                                                <div class="space-y-1 text-xs">
                                                    <p class="font-extrabold text-zinc-900 dark:text-zinc-100 leading-snug">Q: {{ $question->question_text }}</p>
                                                    <div class="p-2.5 bg-zinc-50 dark:bg-zinc-950/50 border border-zinc-100 dark:border-zinc-850 rounded-xl font-bold text-zinc-650 dark:text-zinc-350">
                                                        @if($question->question_type === 'multiple_choice' && $ansVal)
                                                            @php
                                                                $decoded = json_decode($ansVal, true);
                                                                $ansString = is_array($decoded) ? implode(', ', $decoded) : $ansVal;
                                                            @endphp
                                                            A: <span class="text-emerald-600 dark:text-emerald-400 font-extrabold">{{ $ansString }}</span>
                                                        @elseif($ansVal)
                                                            A: <span class="text-emerald-600 dark:text-emerald-400 font-extrabold">{{ $ansVal }}</span>
                                                        @else
                                                            <span class="text-zinc-400 italic">Belum diisi / Tidak menjawab</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center text-zinc-400 dark:text-zinc-500 font-bold italic">
                                    Belum ada responden.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function switchTab(tab) {
        const activeClassBtn = ['border-emerald-600', 'font-black', 'text-emerald-755', 'dark:text-emerald-400'];
        const inactiveClassBtn = ['border-transparent', 'font-bold', 'text-zinc-450', 'hover:text-zinc-700', 'dark:text-zinc-400', 'dark:hover:text-zinc-300'];

        const analyticsBtn = document.getElementById('tab-btn-analytics');
        const respondentsBtn = document.getElementById('tab-btn-respondents');

        const analyticsContent = document.getElementById('tab-content-analytics');
        const respondentsContent = document.getElementById('tab-content-respondents');

        if (tab === 'analytics') {
            // Button styles
            analyticsBtn.classList.remove(...inactiveClassBtn);
            analyticsBtn.classList.add(...activeClassBtn);
            respondentsBtn.classList.remove(...activeClassBtn);
            respondentsBtn.classList.add(...inactiveClassBtn);

            // Content show/hide
            analyticsContent.classList.remove('hidden');
            respondentsContent.classList.add('hidden');
        } else {
            // Button styles
            respondentsBtn.classList.remove(...inactiveClassBtn);
            respondentsBtn.classList.add(...activeClassBtn);
            analyticsBtn.classList.remove(...activeClassBtn);
            analyticsBtn.classList.add(...inactiveClassBtn);

            // Content show/hide
            respondentsContent.classList.remove('hidden');
            analyticsContent.classList.add('hidden');
        }
    }

    function toggleDetails(rowId) {
        const row = document.getElementById(rowId);
        if (row.classList.contains('hidden')) {
            row.classList.remove('hidden');
        } else {
            row.classList.add('hidden');
        }
    }
</script>
@endsection
