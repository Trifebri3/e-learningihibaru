@extends('adminprogram.layouts.app')

@section('title', 'Smart LMS Intelligence & Assessment')

@section('content')
<div class="space-y-6" x-data="{ tab: 'overview' }">

    <!-- Header -->
    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-extrabold uppercase border border-emerald-200">Smart LMS Intelligence</span>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white mt-2">Pusat Analitik Pembelajaran, Soal &amp; Pendampingan</h1>
            <p class="text-xs text-slate-500 mt-1">Deteksi dini peserta butuh pendampingan, analisis kualitas butir soal (CTT), AI Buddy Fasilitator, dan tindak lanjut intervensi.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <form method="GET" action="{{ route('adminprogram.intelligence.index') }}" class="flex flex-wrap items-center gap-2">
                <select name="program_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    @foreach($availablePrograms as $pid)
                        <option value="{{ $pid }}" @selected($programId == $pid)>{{ $programNames[$pid] ?? ('Program #' . $pid) }}</option>
                    @endforeach
                </select>
                <select name="course_class_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    <option value="">Semua Kelas</option>
                    @foreach($allClasses as $clsItem)
                        <option value="{{ $clsItem->id }}" @selected($courseClassId == $clsItem->id)>{{ $clsItem->title }}</option>
                    @endforeach
                </select>
            </form>

            <form method="POST" action="{{ route('adminprogram.intelligence.recompute') }}">
                @csrf
                <input type="hidden" name="program_id" value="{{ $programId }}">
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold cursor-pointer">
                    Hitung Ulang Intelligence
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">{{ session('success') }}</div>
    @endif

    <!-- KPI Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 p-4">
            <div class="text-[11px] font-bold text-slate-400 uppercase">Total Peserta</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ $overview['total_participants'] ?? 0 }}</div>
        </div>
        <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 p-4">
            <div class="text-[11px] font-bold text-slate-400 uppercase">Rata-rata Kehadiran</div>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $overview['avg_attendance_rate'] ?? 0 }}%</div>
        </div>
        <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 p-4">
            <div class="text-[11px] font-bold text-slate-400 uppercase">Rata-rata Nilai</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ $overview['avg_score'] ?? 0 }}</div>
        </div>
        <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 p-4">
            <div class="text-[11px] font-bold text-slate-400 uppercase">Progres Modul</div>
            <div class="text-2xl font-black text-sky-700 mt-1">{{ $overview['avg_module_progress'] ?? 0 }}%</div>
        </div>
        <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 p-4">
            <div class="text-[11px] font-bold text-slate-400 uppercase">High Support Alert</div>
            <div class="text-2xl font-black text-rose-600 mt-1">{{ $overview['high_support_count'] ?? 0 }}</div>
            <div class="text-[10px] text-amber-600 font-semibold">Attention: {{ $overview['attention_count'] ?? 0 }}</div>
        </div>
        <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 p-4">
            <div class="text-[11px] font-bold text-slate-400 uppercase">Intervensi Aktif</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-1">{{ $overview['open_interventions_count'] ?? 0 }}</div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="flex flex-wrap gap-2 bg-white dark:bg-zinc-900 p-2 rounded-2xl border border-slate-200 dark:border-zinc-800 w-fit">
        <button type="button" onclick="showTab('overview')" id="tab-btn-overview" class="px-4 py-2 rounded-xl text-xs font-extrabold bg-emerald-600 text-white cursor-pointer">Profil &amp; Learning Support</button>
        <button type="button" onclick="showTab('classes')" id="tab-btn-classes" class="px-4 py-2 rounded-xl text-xs font-extrabold text-slate-600 hover:bg-slate-50 cursor-pointer">Per Kelas, Modul &amp; Pre/Post-Test</button>
        <button type="button" onclick="showTab('assessment')" id="tab-btn-assessment" class="px-4 py-2 rounded-xl text-xs font-extrabold text-slate-600 hover:bg-slate-50 cursor-pointer">Assessment Intelligence (Per Soal)</button>
        <button type="button" onclick="showTab('interventions')" id="tab-btn-interventions" class="px-4 py-2 rounded-xl text-xs font-extrabold text-slate-600 hover:bg-slate-50 cursor-pointer">Intervention &amp; AI Buddy</button>
    </div>

    <!-- TAB 1: PARTICIPANT PROFILES & LEARNING SUPPORT -->
    <div id="tab-panel-overview" class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 p-6 space-y-4">
        <div>
            <h2 class="text-base font-black text-slate-900 dark:text-white">Participant Intelligence &amp; Antrean Pendampingan</h2>
            <p class="text-xs text-slate-500">Deteksi dini peserta yang membutuhkan dukungan fasilitator berdasarkan kehadiran, tugas, modul, dan nilai asesmen.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 uppercase text-[11px]">
                        <th class="py-3 pr-3">Peserta</th>
                        <th class="py-3 px-3">Prioritas Dukungan</th>
                        <th class="py-3 px-3">Dimensi Belajar</th>
                        <th class="py-3 px-3">Faktor Penjelas &amp; Rekomendasi AI</th>
                        <th class="py-3 pl-3">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($participants as $p)
                        @php
                            $badge = match($p->support_priority) {
                                'high_support' => 'bg-rose-50 text-rose-700 border-rose-200',
                                'attention' => 'bg-amber-50 text-amber-700 border-amber-200',
                                default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            };
                            $label = match($p->support_priority) {
                                'high_support' => 'High Support Priority',
                                'attention' => 'Perlu Perhatian',
                                default => 'Baik / Normal',
                            };
                        @endphp
                        <tr>
                            <td class="py-3 pr-3">
                                @php
                                    $pName = $participantsMap[$p->user_id]['name'] ?? $p->user?->name ?? ('Peserta #' . $p->user_id);
                                    $pEmail = $participantsMap[$p->user_id]['email'] ?? $p->user?->email ?? '';
                                @endphp
                                <div class="font-bold text-slate-900 dark:text-white">{{ $pName }}</div>
                                <div class="text-[11px] text-slate-400">{{ $pEmail }}</div>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold border {{ $badge }}">{{ $label }}</span>
                                <div class="text-[11px] font-bold text-slate-600 mt-1">Engagement: {{ $p->engagement_score }}</div>
                            </td>
                            <td class="py-3 px-3 space-y-0.5">
                                <div>Hadir: <strong>{{ $p->attendance_rate }}%</strong> &bull; Modul: <strong>{{ $p->module_progress_rate }}%</strong></div>
                                <div>Tugas: <strong>{{ $p->assignment_completion_rate }}%</strong> &bull; Nilai: <strong>{{ $p->avg_score }}</strong></div>
                            </td>
                            <td class="py-3 px-3 max-w-md">
                                <div class="text-[11px] font-semibold text-slate-700">{{ implode(' • ', $p->explainable_factors ?? []) }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">{{ $p->ai_recommendation }}</div>
                            </td>
                            <td class="py-3 pl-3">
                                <form method="POST" action="{{ route('adminprogram.intelligence.interventions.store') }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="participant_user_id" value="{{ $p->user_id }}">
                                    <input type="hidden" name="program_id" value="{{ $programId }}">
                                    <input type="hidden" name="finding_summary" value="{{ implode('; ', $p->explainable_factors ?? ['Monitoring rutin']) }}">
                                    <input type="hidden" name="action_type" value="consult">
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-[11px] font-bold hover:bg-emerald-700 cursor-pointer">
                                        Catat Pendampingan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-slate-400">Belum ada data peserta pada program ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $participants->links() }}</div>
    </div>

    <!-- TAB 1B: PER KELAS, PER MODUL/KONTEN & PRE-TEST VS POST-TEST -->
    <div id="tab-panel-classes" class="hidden space-y-6">
        <!-- Pre-Test vs Post-Test Learning Gain -->
        <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 p-6 space-y-4">
            <div>
                <h2 class="text-base font-black text-slate-900 dark:text-white">Evaluasi Pre-Test vs Post-Test (Learning Gain)</h2>
                <p class="text-xs text-slate-500">Perbandingan capaian awal dan akhir peserta per kelas untuk mengukur efektivitas pembelajaran.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($classModuleIntel['pre_post_tests'] ?? [] as $pp)
                    <div class="p-4 rounded-2xl border border-emerald-200 bg-emerald-50/40 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-black text-slate-900">{{ $pp['course_class_title'] }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $pp['learning_gain'] >= 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700' }}">
                                Gain: {{ $pp['learning_gain'] >= 0 ? '+' : '' }}{{ $pp['learning_gain'] }} poin ({{ $pp['normalized_gain_pct'] }}%)
                            </span>
                        </div>
                        <div class="text-[11px] text-slate-500">{{ $pp['pre_quiz_title'] }} ({{ $pp['pre_avg'] }}) &rarr; {{ $pp['post_quiz_title'] }} ({{ $pp['post_avg'] }})</div>
                        <div class="text-xs font-bold text-emerald-800">{{ $pp['improved_users'] }} dari {{ $pp['paired_users'] }} peserta mengalami peningkatan skor.</div>
                    </div>
                @empty
                    <div class="col-span-2 text-xs text-slate-400 py-3">Belum ada pasangan kuis Pre-Test dan Post-Test pada kelas yang dipilih (buat minimal 2 kuis atau beri nama "Pre-Test" dan "Post-Test").</div>
                @endforelse
            </div>
        </div>

        <!-- Performa Per Kelas -->
        <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 p-6 space-y-4">
            <h2 class="text-base font-black text-slate-900 dark:text-white">Analitik Per Kelas</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 uppercase text-[11px]">
                            <th class="py-2.5 pr-3">Nama Kelas</th>
                            <th class="py-2.5 px-3">Tanggal</th>
                            <th class="py-2.5 px-3">Komponen</th>
                            <th class="py-2.5 px-3">Kehadiran</th>
                            <th class="py-2.5 px-3">Tugas</th>
                            <th class="py-2.5 px-3">Modul Selesai</th>
                            <th class="py-2.5 pl-3">Rata-rata Kuis</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($classModuleIntel['classes'] ?? [] as $cm)
                            <tr>
                                <td class="py-2.5 pr-3 font-bold text-slate-900 dark:text-white">{{ $cm['title'] }}</td>
                                <td class="py-2.5 px-3 text-slate-500">{{ $cm['execution_date'] ?? '-' }}</td>
                                <td class="py-2.5 px-3 text-slate-600">{{ $cm['materials_count'] }} Modul &bull; {{ $cm['assignments_count'] }} Tugas &bull; {{ $cm['quizzes_count'] }} Kuis</td>
                                <td class="py-2.5 px-3 font-bold text-emerald-700">{{ $cm['attendance_rate_pct'] }}%</td>
                                <td class="py-2.5 px-3 font-bold text-sky-700">{{ $cm['assignment_rate_pct'] }}%</td>
                                <td class="py-2.5 px-3 font-bold text-indigo-700">{{ $cm['module_completion_pct'] }}%</td>
                                <td class="py-2.5 pl-3 font-black text-slate-900 dark:text-white">{{ $cm['quiz_avg_score'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-6 text-center text-slate-400">Belum ada kelas pada program ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Analitik Per Konten / Modul -->
        <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 p-6 space-y-4">
            <div>
                <h2 class="text-base font-black text-slate-900 dark:text-white">Analitik Per Konten / Modul Pembelajaran</h2>
                <p class="text-xs text-slate-500">Mendeteksi modul mana yang paling sulit dipahami (banyak diulang/revisit atau tingkat penyelesaian rendah).</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 uppercase text-[11px]">
                            <th class="py-2.5 pr-3">Kelas &amp; Modul</th>
                            <th class="py-2.5 px-3">Dibuka</th>
                            <th class="py-2.5 px-3">Selesai</th>
                            <th class="py-2.5 px-3">Diulang (Revisit)</th>
                            <th class="py-2.5 px-3">Durasi Rata-rata</th>
                            <th class="py-2.5 pl-3">Status Pemahaman</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($classModuleIntel['modules'] ?? [] as $mm)
                            @php
                                $mBadge = $mm['status_flag'] === 'Perlu Penguatan'
                                    ? 'bg-rose-50 text-rose-700 border-rose-200'
                                    : 'bg-emerald-50 text-emerald-700 border-emerald-200';
                            @endphp
                            <tr>
                                <td class="py-2.5 pr-3">
                                    <div class="font-bold text-slate-900 dark:text-white">#{{ $mm['order_number'] }} {{ $mm['title'] }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $mm['course_class_title'] }} {{ $mm['is_mandatory'] ? '• Wajib' : '' }}</div>
                                </td>
                                <td class="py-2.5 px-3 font-semibold text-slate-700">{{ $mm['opened_count'] }}x</td>
                                <td class="py-2.5 px-3 font-bold text-emerald-700">{{ $mm['completed_count'] }} ({{ $mm['completion_rate_pct'] }}%)</td>
                                <td class="py-2.5 px-3 font-semibold text-amber-700">{{ $mm['revisit_count'] }}x</td>
                                <td class="py-2.5 px-3 text-slate-500">{{ $mm['avg_duration_seconds'] }} dtk</td>
                                <td class="py-2.5 pl-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold border {{ $mBadge }}">{{ $mm['status_flag'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-slate-400">Belum ada materi/modul pada kelas ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 2: ASSESSMENT INTELLIGENCE (CTT PER SOAL & PALING BANYAK SALAH) -->
    <div id="tab-panel-assessment" class="hidden space-y-6">
        <!-- Top Soal Paling Banyak Salah -->
        <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-black text-slate-900 dark:text-white">Top Soal Paling Banyak Salah (Ujian / Pre-Test / Post-Test)</h2>
                    <p class="text-xs text-slate-500">Menampilkan nomor soal yang paling sering dijawab salah oleh peserta sebagai acuan evaluasi materi atau perbaikan soal.</p>
                </div>
                <form method="GET" action="{{ route('adminprogram.intelligence.index') }}" class="flex items-center gap-2">
                    <input type="hidden" name="program_id" value="{{ $programId }}">
                    @if($courseClassId)<input type="hidden" name="course_class_id" value="{{ $courseClassId }}">@endif
                    <select name="quiz_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                        <option value="">Semua Ujian / Pre-Test / Post-Test</option>
                        @foreach($quizzesList ?? [] as $qz)
                            <option value="{{ $qz->id }}" @selected(($selectedQuizId ?? null) == $qz->id)>{{ $qz->title }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($mostMissedQuestions ?? [] as $mq)
                    @php
                        $wrongPct = round((1 - $mq->difficulty_index) * 100, 1);
                        $wrongCount = (int) round((1 - $mq->difficulty_index) * $mq->attempts_count);
                        $topDistractor = null;
                        if (!empty($mq->distractor_stats) && is_array($mq->distractor_stats)) {
                            $stats = $mq->distractor_stats;
                            arsort($stats);
                            $topKey = array_key_first($stats);
                            $topDistractor = $topKey !== null ? ($topKey . ' (' . $stats[$topKey] . 'x)') : null;
                        }
                    @endphp
                    <div class="p-4 rounded-2xl border {{ $wrongPct >= 50 ? 'border-rose-200 bg-rose-50/40' : 'border-slate-200 bg-slate-50/60' }} space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-black text-slate-900">{{ $mq->quiz?->title ?? 'Ujian' }} &bull; Soal No. {{ $mq->question_index + 1 }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700">Salah {{ $wrongPct }}%</span>
                        </div>
                        <p class="text-xs text-slate-700 line-clamp-2">{{ $mq->question_text }}</p>
                        <div class="text-[11px] text-slate-500 flex items-center justify-between pt-1 border-t border-slate-200/70">
                            <span>Salah: <strong>{{ $wrongCount }} / {{ $mq->attempts_count }}</strong> peserta</span>
                            @if($topDistractor)
                                <span>Opsi terbanyak: <strong>{{ $topDistractor }}</strong></span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-xs text-slate-400 py-3">Belum ada data pengerjaan kuis/ujian.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 p-6 space-y-4">
            <div>
                <h2 class="text-base font-black text-slate-900 dark:text-white">Detail Analisis Kualitas Per Butir Soal (CTT)</h2>
                <p class="text-xs text-slate-500">Diurutkan dari soal yang paling banyak salah. Indeks Kesulitan ($P_i = R_i/N_i$), Daya Pembeda ($D_i$), Omission Rate, dan status evaluasi AI.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 uppercase text-[11px]">
                            <th class="py-2.5 pr-3">Ujian &amp; No. Soal</th>
                            <th class="py-2.5 px-3">Pertanyaan</th>
                            <th class="py-2.5 px-3">Salah (%)</th>
                            <th class="py-2.5 px-3">Difficulty ($P_i$)</th>
                            <th class="py-2.5 px-3">Discrimination ($D_i$)</th>
                            <th class="py-2.5 px-3">Omission</th>
                            <th class="py-2.5 pl-3">Evaluasi AI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($questionAnalytics as $qa)
                            @php
                                $qBadge = match($qa->evaluation_label) {
                                    'Baik' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'Mudah' => 'bg-sky-50 text-sky-700 border-sky-200',
                                    'Tinjau' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default => 'bg-slate-100 text-slate-600 border-slate-200',
                                };
                                $qWrongPct = $qa->attempts_count > 0 ? round((1 - $qa->difficulty_index) * 100, 1) : 0;
                            @endphp
                            <tr>
                                <td class="py-2.5 pr-3 font-bold text-slate-800">{{ $qa->quiz?->title ?? 'Kuis' }} #{{ $qa->question_index + 1 }}</td>
                                <td class="py-2.5 px-3 text-slate-600 max-w-sm truncate">{{ $qa->question_text }}</td>
                                <td class="py-2.5 px-3 font-extrabold {{ $qWrongPct >= 50 ? 'text-rose-600' : 'text-slate-700' }}">{{ $qWrongPct }}%</td>
                                <td class="py-2.5 px-3 font-bold">{{ $qa->difficulty_index }}</td>
                                <td class="py-2.5 px-3 font-bold">{{ $qa->discrimination_index }}</td>
                                <td class="py-2.5 px-3">{{ round($qa->omission_rate * 100, 1) }}%</td>
                                <td class="py-2.5 pl-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold border {{ $qBadge }}">{{ $qa->evaluation_label }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-6 text-center text-slate-400">Belum ada butir soal kuis yang dianalisis pada program ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 3: INTERVENTION CENTER & AI BUDDY FASILITATOR -->
    <div id="tab-panel-interventions" class="hidden grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 p-6 space-y-4">
            <h2 class="text-base font-black text-slate-900 dark:text-white">Intervention &amp; Follow-up Center</h2>
            <div class="divide-y divide-slate-100 text-xs">
                @forelse($interventions as $inv)
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        @php
                            $invName = $participantsMap[$inv->participant_user_id]['name'] ?? $inv->participant?->name ?? ('Peserta #' . $inv->participant_user_id);
                        @endphp
                        <div>
                            <div class="font-bold text-slate-900">{{ $invName }} &bull; <span class="uppercase text-emerald-700">{{ $inv->action_type }}</span></div>
                            <div class="text-slate-600 mt-0.5">{{ $inv->finding_summary }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">Status: <strong>{{ $inv->status }}</strong></div>
                        </div>
                        @if($inv->status !== 'resolved')
                            <form method="POST" action="{{ route('adminprogram.intelligence.interventions.resolve', $inv->id) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="resolved">
                                <input type="hidden" name="outcome_improved" value="1">
                                <input type="text" name="outcome_notes" placeholder="Catatan hasil..." class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs">
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-bold text-xs cursor-pointer">Selesaikan</button>
                            </form>
                        @else
                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">Selesai: {{ $inv->outcome_notes ?? 'Membaik' }}</span>
                        @endif
                    </div>
                @empty
                    <p class="py-6 text-center text-slate-400">Belum ada catatan intervensi.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 p-6 space-y-4">
            <h2 class="text-base font-black text-slate-900 dark:text-white">AI Buddy Fasilitator</h2>
            <p class="text-xs text-slate-500">Tanyakan ringkasan peserta berisiko atau evaluasi soal ujian.</p>
            <div id="fac-buddy-reply" class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-700 hidden"></div>
            <form onsubmit="askFacilitatorBuddy(event)" class="space-y-2.5">
                <input id="fac-buddy-q" type="text" value="Berikan ringkasan peserta butuh dukungan dan soal yang perlu ditinjau" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs" required>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold cursor-pointer">Tanya AI Buddy</button>
            </form>
        </div>
    </div>
</div>

<script>
function showTab(name) {
    ['overview', 'classes', 'assessment', 'interventions'].forEach(t => {
        document.getElementById('tab-panel-' + t).classList.toggle('hidden', t !== name);
        const btn = document.getElementById('tab-btn-' + t);
        if (t === name) {
            btn.className = 'px-4 py-2 rounded-xl text-xs font-extrabold bg-emerald-600 text-white cursor-pointer';
        } else {
            btn.className = 'px-4 py-2 rounded-xl text-xs font-extrabold text-slate-600 hover:bg-slate-50 cursor-pointer';
        }
    });
}

async function askFacilitatorBuddy(e) {
    e.preventDefault();
    const q = document.getElementById('fac-buddy-q').value;
    const box = document.getElementById('fac-buddy-reply');
    box.classList.remove('hidden');
    box.textContent = 'Memproses analisis AI...';
    const res = await fetch('{{ route('adminprogram.intelligence.ai-buddy.ask') }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ question: q, program_id: {{ $programId }} })
    });
    const data = await res.json();
    box.textContent = data.answer || 'Tidak ada respons.';
}
</script>
@endsection
