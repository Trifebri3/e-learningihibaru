@extends('peserta.layouts.app')

@section('title', 'Pusat Pengaduan & Layanan')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-8">

    <div class="bg-gradient-to-r from-emerald-800 to-emerald-950 text-white rounded-[2rem] p-8 md:p-12 shadow-lg relative overflow-hidden border border-emerald-700/20">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-block text-[10px] font-black uppercase tracking-widest bg-emerald-700/50 text-emerald-200 px-3 py-1 rounded-lg border border-emerald-600/30 mb-4">
                Pusat Bantuan & Pengaduan
            </span>
            <h1 class="text-3xl md:text-4xl font-black tracking-tight">Kirim Pengaduan & Aspirasi Anda</h1>
            <p class="text-xs md:text-sm text-emerald-100/70 mt-2 font-medium leading-relaxed">
                Kami siap membantu menyelesaikan kendala belajar Anda. Ajukan keluhan seputar sistem IT, konten pembelajaran, atau hal lainnya langsung melalui portal ini.
            </p>
        </div>
        <div class="absolute right-0 bottom-0 w-64 h-64 bg-emerald-600/10 rounded-full blur-3xl -mr-20 -mb-20"></div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold p-4 rounded-2xl shadow-sm text-sm">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
                <div>
                    <h2 class="text-lg font-black text-slate-900 dark:text-zinc-100">Buat Pengaduan Baru</h2>
                    <p class="text-xs text-slate-500 mt-1">Harap isi detail keluhan Anda dengan lengkap agar dapat diproses dengan cepat.</p>
                </div>

                <form action="{{ route('participant.complaints.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 uppercase tracking-wider mb-2">
                            Tipe Pengaduan <span class="text-red-500">*</span>
                        </label>
                        <select name="type"
                                id="type-select"
                                required
                                onchange="toggleProgramField()"
                                class="w-full bg-slate-50 dark:bg-zinc-950 border border-slate-300 dark:border-zinc-800 rounded-xl p-3 text-sm focus:ring-emerald-500 focus:border-emerald-500 font-medium">
                            <option value="IT" {{ old('type') === 'IT' ? 'selected' : '' }}>Layanan IT / Kendala Teknis</option>
                            <option value="PROGRAM" {{ old('type') === 'PROGRAM' ? 'selected' : '' }}>Kendala Program Belajar / Kurikulum</option>
                            <option value="PELANGGARAN" {{ old('type') === 'PELANGGARAN' ? 'selected' : '' }}>Pelanggaran</option>
                            <option value="LAINNYA" {{ old('type') === 'LAINNYA' ? 'selected' : '' }}>Lain-lain / Umum</option>
                        </select>
                    </div>

                    <div id="program-field" class="hidden">
                        <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 uppercase tracking-wider mb-2">
                            Pilih Program Terkait <span class="text-red-500">*</span>
                        </label>
                        <select name="program_id"
                                id="program-select"
                                class="w-full bg-slate-50 dark:bg-zinc-950 border border-slate-300 dark:border-zinc-800 rounded-xl p-3 text-sm focus:ring-emerald-500 focus:border-emerald-500 font-medium">
                            <option value="">-- Pilih Program --</option>
                            @foreach($enrolledPrograms as $prog)
                                <option value="{{ $prog['program_id'] }}" {{ old('program_id') == $prog['program_id'] ? 'selected' : '' }}>{{ $prog['program_name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="offender-field" class="hidden">
                        <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 uppercase tracking-wider mb-2">
                            Nama Pelaku
                        </label>
                        <input type="text"
                               name="offender_name"
                               id="offender-input"
                               value="{{ old('offender_name') }}"
                               placeholder="Nama pelaku pelanggaran..."
                               class="w-full bg-slate-50 dark:bg-zinc-950 border border-slate-300 dark:border-zinc-800 rounded-xl p-3 text-sm focus:ring-emerald-500 focus:border-emerald-500 font-medium">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 uppercase tracking-wider mb-2">
                            Subjek Pengaduan <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="subject"
                               required
                               value="{{ old('subject') }}"
                               placeholder="Cth: Gagal memutar video materi..."
                               class="w-full bg-slate-50 dark:bg-zinc-950 border border-slate-300 dark:border-zinc-800 rounded-xl p-3 text-sm focus:ring-emerald-500 focus:border-emerald-500 font-medium">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 uppercase tracking-wider mb-2">
                            Rincian Keluhan <span class="text-red-500">*</span>
                        </label>
                        <textarea name="content"
                                  rows="5"
                                  required
                                  placeholder="Jelaskan secara detail masalah Anda di sini..."
                                  class="w-full bg-slate-50 dark:bg-zinc-950 border border-slate-300 dark:border-zinc-800 rounded-xl p-3 text-sm focus:ring-emerald-500 focus:border-emerald-500 font-medium">{{ old('content') }}</textarea>
                        <p id="offender-note" class="text-[10px] text-zinc-550 dark:text-zinc-400 mt-1.5 hidden font-semibold">
                            Catatan: Jika berkaitan dengan pelanggaran orang lain, mohon sertakan nama pelanggar.
                        </p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-zinc-300 uppercase tracking-wider mb-2">
                            Link Bukti (Opsional)
                        </label>
                        <input type="text"
                               name="evidence_link"
                               value="{{ old('evidence_link') }}"
                               placeholder="Cth: https://drive.google.com/..."
                               class="w-full bg-slate-50 dark:bg-zinc-950 border border-slate-300 dark:border-zinc-800 rounded-xl p-3 text-sm focus:ring-emerald-500 focus:border-emerald-500 font-medium">
                    </div>

                    <button type="submit"
                            class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl shadow-md transition-all text-xs uppercase tracking-wider active:scale-[0.99]">
                        Kirim Pengaduan
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <h2 class="text-xl font-black text-slate-900 dark:text-zinc-100 border-b border-slate-200 dark:border-zinc-800 pb-4">
                Riwayat Laporan Anda
            </h2>

            @forelse($complaints as $c)
                <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-3xl p-6 shadow-sm space-y-4 hover:border-emerald-500/30 transition duration-300">

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 text-[9px] font-black uppercase rounded-lg border {{ $c->type === 'IT' ? 'bg-blue-50 text-blue-700 border-blue-100' : ($c->type === 'PROGRAM' ? 'bg-purple-50 text-purple-700 border-purple-100' : ($c->type === 'PELANGGARAN' ? 'bg-rose-50 text-rose-700 border-rose-100' : 'bg-slate-50 text-slate-700 border-slate-100')) }}">
                                {{ $c->type }}
                            </span>
                            @if(in_array($c->type, ['PROGRAM', 'PELANGGARAN']))
                                <span class="text-xs font-bold text-slate-500">
                                    &bull; {{ $c->program_name }}
                                </span>
                            @endif
                            @if($c->type === 'PELANGGARAN' && $c->offender_name)
                                <span class="text-xs font-bold text-slate-500">
                                    &bull; Pelaku: <span class="text-rose-600 font-extrabold">{{ $c->offender_name }}</span>
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-[10px] text-slate-400 font-semibold">
                                {{ $c->created_at->format('d M Y, H:i') }}
                            </span>
                            <span class="px-3 py-1 text-[9px] font-black uppercase rounded-lg border {{ $c->status === 'resolved' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : ($c->status === 'processed' ? 'bg-blue-50 text-blue-700 border-blue-100' : 'bg-amber-50 text-amber-700 border-amber-100') }}">
                                {{ $c->status === 'resolved' ? 'SELESAI' : ($c->status === 'processed' ? 'DIPROSES' : 'PENDING') }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-zinc-100">{{ $c->subject }}</h3>
                        <p class="text-sm text-slate-600 dark:text-zinc-400 mt-2 leading-relaxed whitespace-pre-line">
                            {{ $c->content }}
                        </p>
                        @if($c->evidence_link)
                            <div class="mt-3">
                                <a href="{{ $c->evidence_link }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1.5 text-xs text-blue-600 hover:text-blue-800 font-bold underline transition">
                                    🔗 Lihat Bukti Pengaduan
                                </a>
                            </div>
                        @endif
                    </div>

                    @if($c->admin_response)
                        <div class="bg-emerald-50/55 dark:bg-zinc-950/40 border-l-4 border-emerald-600 p-4 rounded-r-2xl space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-black text-emerald-800 dark:text-emerald-400"> Respon Administrator</span>
                                <span class="text-[10px] text-slate-400 font-semibold">
                                    {{ $c->responded_at ? $c->responded_at->format('d M Y, H:i') : '' }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-700 dark:text-zinc-300 leading-relaxed whitespace-pre-line font-medium">
                                {{ $c->admin_response }}
                            </p>
                        </div>
                    @endif

                </div>
            @empty
                <div class="text-center p-12 bg-white dark:bg-zinc-900 rounded-3xl border border-slate-200 dark:border-zinc-800 border-dashed">
                    <p class="text-slate-400 font-bold">Belum ada pengaduan yang dikirimkan.</p>
                </div>
            @endforelse
        </div>

    </div>
</div>

<script>
    function toggleProgramField() {
        const typeSelect = document.getElementById('type-select');
        const programField = document.getElementById('program-field');
        const programSelect = document.getElementById('program-select');
        const offenderField = document.getElementById('offender-field');
        const offenderNote = document.getElementById('offender-note');

        if (typeSelect.value === 'PROGRAM') {
            programField.classList.remove('hidden');
            programSelect.required = true;
            offenderField.classList.add('hidden');
            offenderNote.classList.add('hidden');
        } else if (typeSelect.value === 'PELANGGARAN') {
            programField.classList.remove('hidden');
            programSelect.required = true;
            offenderField.classList.remove('hidden');
            offenderNote.classList.remove('hidden');
        } else {
            programField.classList.add('hidden');
            programSelect.required = false;
            programSelect.value = '';
            offenderField.classList.add('hidden');
            offenderNote.classList.add('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        toggleProgramField();
    });
</script>
@endsection
