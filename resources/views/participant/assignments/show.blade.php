@extends('peserta.layouts.app')

@section('title', 'Tugas: ' . $assignment->title)

@section('content')
@php
    $isLocked = false;
    $statusText = 'Belum Mengumpulkan';
    $statusColor = 'bg-slate-100 text-slate-700 dark:bg-zinc-800 dark:text-zinc-300';

    if ($submission) {
        if ($submission->status === 'graded') {
            $isLocked = true;
            $statusText = 'Selesai Dinilai';
            $statusColor = 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400';
        } elseif ($submission->status === 'rejected') {
            $isLocked = false; // Boleh disubmit ulang meskipun lewat tenggat karena perlu revisi
            $statusText = 'Perlu Revisi / Ditolak';
            $statusColor = 'bg-rose-100 text-rose-800 dark:bg-rose-900/30 dark:text-rose-400';
        } else {
            // status === 'submitted'
            $statusText = 'Menunggu Penilaian';
            $statusColor = 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400';
            if (now()->greaterThan($assignment->due_date)) {
                $isLocked = true;
            }
        }
    } else {
        if (now()->greaterThan($assignment->due_date)) {
            $isLocked = true;
            $statusText = 'Terlewat (Tenggat Habis)';
            $statusColor = 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400';
        }
    }
@endphp

<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('participant.classes.show', $assignment->course_class_id) }}"
           class="inline-flex items-center gap-2 text-sm font-bold text-eco-600 hover:text-eco-800 dark:text-emerald-400 dark:hover:text-emerald-300 transition-colors">
            &larr; Kembali ke Ruang Kelas
        </a>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-3xl shadow-xl border border-slate-200/60 dark:border-zinc-800/80 overflow-hidden transition-all duration-300 hover:shadow-2xl">

        <div class="bg-gradient-to-r from-eco-700 via-eco-600 to-emerald-700 p-8 text-white relative">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-white/10 via-transparent to-transparent opacity-60"></div>
            <div class="relative z-10">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-2">
                    <span class="px-3 py-1 text-xs font-black tracking-wider uppercase rounded-full {{ $statusColor }} shadow-sm">
                        {{ $statusText }}
                    </span>
                    <span class="text-xs font-semibold bg-white/10 px-3 py-1 rounded-full backdrop-blur-sm">
                        Tenggat: {{ $assignment->due_date->format('d M Y, H:i') }}
                    </span>
                </div>
                <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight mt-2">{{ $assignment->title }}</h1>
            </div>
        </div>

        <div class="p-8 space-y-8">
            <div class="bg-slate-50 dark:bg-zinc-900/50 p-6 rounded-2xl border border-slate-100 dark:border-zinc-800/50">
                <h3 class="text-xs font-extrabold text-eco-600 dark:text-emerald-400 uppercase tracking-widest mb-3">Deskripsi / Petunjuk</h3>
                <p class="text-slate-700 dark:text-zinc-300 text-sm whitespace-pre-wrap leading-relaxed">{{ $assignment->description }}</p>

                @if($assignment->attachment_path)
                    <div class="mt-4 pt-4 border-t border-slate-200/60 dark:border-zinc-800/60">
                        <a href="{{ asset('storage/' . $assignment->attachment_path) }}"
                           target="_blank"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-eco-50 dark:bg-zinc-800 text-eco-700 dark:text-emerald-400 text-xs font-bold rounded-xl hover:bg-eco-100 dark:hover:bg-zinc-700 transition">
                            Unduh Lampiran Soal
                        </a>
                    </div>
                @endif
            </div>

            @if(session('success'))
                <div class="p-4 bg-emerald-50 dark:bg-emerald-950/20 border-l-4 border-emerald-500 rounded-r-xl text-emerald-800 dark:text-emerald-400 text-sm font-bold shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-red-50 dark:bg-red-950/20 border-l-4 border-red-500 rounded-r-xl text-red-800 dark:text-red-400 text-sm font-bold shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($submission)
                @if($submission->status === 'rejected')
                    <div class="p-6 bg-rose-50 dark:bg-rose-950/20 border border-rose-200/80 dark:border-rose-900/30 rounded-2xl shadow-sm">
                        <div class="flex items-start gap-3">
                            <div>
                                <h4 class="font-extrabold text-rose-800 dark:text-rose-400 text-sm mb-1">Tugas Anda Membutuhkan Revisi</h4>
                                <p class="text-rose-700 dark:text-rose-300 text-xs leading-relaxed">
                                    Catatan / Feedback Admin: <strong class="text-rose-900 dark:text-rose-200">"{{ $submission->feedback ?? 'Silakan perbaiki tugas Anda.' }}"</strong>
                                </p>
                                <p class="text-rose-600 dark:text-rose-400 text-[10px] mt-2 font-medium">
                                    * Silakan lakukan revisi pada formulir di bawah ini dan kumpulkan kembali sebelum tenggat berakhir jika memungkinkan.
                                </p>
                            </div>
                        </div>
                    </div>
                @elseif($submission->status === 'graded')
                    <div class="p-6 bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-200/80 dark:border-emerald-900/30 rounded-2xl shadow-sm">
                        <div class="flex items-start gap-4">
                            <div>
                                <h4 class="font-extrabold text-emerald-800 dark:text-emerald-400 text-sm mb-1">Tugas Selesai Dinilai</h4>
                                <p class="text-emerald-900 dark:text-emerald-300 text-2xl font-black mt-1">Skor: {{ $submission->score }} <span class="text-xs font-bold text-slate-500">/ 100</span></p>
                                @if($submission->feedback)
                                    <p class="text-emerald-700 dark:text-emerald-400 text-xs mt-3 bg-white/50 dark:bg-zinc-800/40 p-3 rounded-lg border border-emerald-100 dark:border-emerald-900/20">
                                        Catatan Penilai: "{{ $submission->feedback }}"
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="p-5 bg-amber-50 dark:bg-amber-950/10 border border-amber-200/80 dark:border-amber-900/20 rounded-2xl shadow-sm flex items-center gap-3">
                        <div class="text-xs text-amber-800 dark:text-amber-400">
                            Tugas Anda telah dikumpulkan pada <strong class="text-amber-900 dark:text-amber-200">{{ $submission->submitted_at->format('d/m/Y H:i') }}</strong>. Mohon menunggu penilaian dari narasumber.
                        </div>
                    </div>
                @endif
            @endif

            <form action="{{ route('participant.assignments.submit', $assignment->id) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6">
                @csrf

                @foreach(($assignment->submission_schema ?? []) as $req)
                    @php
                        $reqId = $req['id'];
                        $previousValue = $submission->submitted_data[$reqId]['value'] ?? $submission->submitted_data[$reqId]['url'] ?? $submission->submitted_data[$reqId]['text'] ?? '';
                        $previousFile = $submission->submitted_data[$reqId]['file_path'] ?? null;
                    @endphp

                    <div class="border-b border-slate-100 dark:border-zinc-800 pb-6 last:border-0 last:pb-0">
                        <label class="block text-sm font-bold text-slate-800 dark:text-zinc-200 mb-2 flex items-center justify-between">
                            <span>{{ $req['label'] }}</span>
                            @if($req['is_required'])
                                <span class="text-red-500 text-xs font-bold uppercase tracking-wider">* Wajib</span>
                            @endif
                        </label>

                        @if($req['type'] === 'file')
                            <div class="space-y-3">
                                @if($previousFile)
                                    <div class="bg-blue-50 dark:bg-blue-950/15 p-3.5 rounded-xl border border-blue-200/50 dark:border-blue-900/20 flex items-center justify-between gap-4">
                                        <div class="flex items-center gap-2.5 text-xs text-blue-800 dark:text-blue-400">
                                            <div>
                                                <span class="font-bold block">File Sudah Diunggah</span>
                                                <a href="{{ asset('storage/' . $previousFile) }}" target="_blank" class="underline hover:text-blue-900 dark:hover:text-blue-300 font-medium">
                                                    Lihat / Unduh Dokumen
                                                </a>
                                            </div>
                                        </div>
                                        @if(!$isLocked)
                                            <span class="text-[10px] bg-blue-100 text-blue-800 font-bold px-2 py-0.5 rounded uppercase tracking-wider">Tersimpan</span>
                                        @endif
                                    </div>
                                @endif

                                @if(!$isLocked)
                                    <input type="file"
                                           name="{{ $reqId }}"
                                           {{ ($req['is_required'] && !$previousFile) ? 'required' : '' }}
                                           class="w-full text-sm text-slate-500 dark:text-zinc-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-eco-50 file:text-eco-700 dark:file:bg-zinc-800 dark:file:text-emerald-400 hover:file:bg-eco-100 dark:hover:file:bg-zinc-700 transition cursor-pointer">
                                    @if($previousFile)
                                        <p class="text-[10px] text-slate-400 mt-1">* Kosongkan file jika tidak ingin mengubah dokumen yang sudah diunggah sebelumnya.</p>
                                    @endif
                                @endif
                            </div>

                        @elseif($req['type'] === 'link')
                            <input type="url"
                                   name="{{ $reqId }}"
                                   value="{{ old($reqId, $previousValue) }}"
                                   {{ $req['is_required'] ? 'required' : '' }}
                                   {{ $isLocked ? 'disabled' : '' }}
                                   placeholder="https://example.com/bukti-tugas"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-zinc-800 dark:bg-zinc-950 focus:ring-2 focus:ring-eco-600 focus:border-eco-600 dark:focus:ring-emerald-500 dark:focus:border-emerald-500 text-sm transition disabled:bg-slate-50 dark:disabled:bg-zinc-900/50 disabled:text-slate-500 dark:disabled:text-zinc-500">

                        @else
                            {{-- Tipe Text --}}
                            <textarea name="{{ $reqId }}"
                                      rows="4"
                                      {{ $req['is_required'] ? 'required' : '' }}
                                      {{ $isLocked ? 'disabled' : '' }}
                                      placeholder="Tuliskan jawaban Anda di sini..."
                                      class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-zinc-800 dark:bg-zinc-950 focus:ring-2 focus:ring-eco-600 focus:border-eco-600 dark:focus:ring-emerald-500 dark:focus:border-emerald-500 text-sm transition disabled:bg-slate-50 dark:disabled:bg-zinc-900/50 disabled:text-slate-500 dark:disabled:text-zinc-500">{{ old($reqId, $previousValue) }}</textarea>
                        @endif
                    </div>
                @endforeach

                @if(!$isLocked)
                    <div class="pt-4 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-eco-600 to-emerald-700 hover:from-eco-700 hover:to-emerald-800 text-white font-black rounded-2xl shadow-lg hover:shadow-xl active:scale-[0.98] transition-all duration-200">
                            Kumpulkan Tugas
                        </button>
                    </div>
                @else
                    <div class="pt-4 flex items-center justify-center gap-2 bg-slate-50 dark:bg-zinc-900/30 p-4 rounded-2xl border border-dashed border-slate-200 dark:border-zinc-800/80">
                        <p class="text-xs text-slate-500 dark:text-zinc-400 font-bold">
                            Tugas dikunci. Pengumpulan baru atau perubahan sudah tidak dapat dilakukan.
                        </p>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection
