@extends('adminprogram.layouts.app')

@section('title', 'Tinjau Pengaduan: ' . $complaint->subject)

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-6">

    <div class="mb-4">
        <a href="{{ route('adminprogram.complaints.index') }}" class="text-sm font-bold text-slate-600 hover:text-slate-900 inline-flex items-center gap-1 transition">
            &larr; Kembali ke Daftar Pengaduan
        </a>
    </div>

    <!-- Layout Dua Kolom -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <!-- Detail Pengaduan (Kolom Kiri - Lebar) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
                
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <span class="text-xs font-extrabold px-3 py-1 rounded-full border uppercase
                          {{ $complaint->type === 'IT' ? 'bg-blue-50 text-blue-700 border-blue-100' : ($complaint->type === 'PELANGGARAN' ? 'bg-rose-50 text-rose-700 border-rose-100' : ($complaint->type === 'PROGRAM' ? 'bg-purple-50 text-purple-700 border-purple-100' : 'bg-slate-50 text-slate-700 border-slate-100')) }}">
                        {{ $complaint->type }}
                    </span>
                    <span class="text-xs text-slate-400 font-semibold">
                        {{ $complaint->created_at->format('d M Y, H:i') }}
                    </span>
                </div>

                <div class="space-y-2">
                    <h1 class="text-2xl font-black text-slate-900 dark:text-zinc-100 leading-snug">{{ $complaint->subject }}</h1>
                    <p class="text-xs text-slate-500 font-semibold">
                        Diajukan oleh: <span class="text-slate-800">{{ $complaint->user_name }}</span> ({{ $complaint->user_email }})
                        @if($complaint->user_nip)
                            | NIP: <span class="text-slate-800 font-bold">{{ $complaint->user_nip }}</span>
                        @endif
                    </p>
                    @if($complaint->program_name)
                        <p class="text-xs text-slate-500 font-semibold">
                            Program: <span class="text-emerald-700 font-bold">{{ $complaint->program_name }}</span>
                        </p>
                    @endif
                    @if($complaint->type === 'PELANGGARAN' && $complaint->offender_name)
                        <p class="text-xs text-slate-500 font-semibold">
                            Nama Pelaku: <span class="text-rose-600 font-extrabold">{{ $complaint->offender_name }}</span>
                        </p>
                    @endif
                </div>

                <div class="border-t border-slate-100 pt-6">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Isi Pengaduan</p>
                    <div class="text-sm text-slate-700 dark:text-zinc-300 leading-relaxed whitespace-pre-line bg-slate-50 dark:bg-zinc-950 p-6 rounded-2xl border border-slate-100 mb-4">
                        {{ $complaint->content }}
                    </div>
                    @if($complaint->evidence_link)
                        <div class="mt-4 p-4 bg-blue-50 border border-blue-100 rounded-2xl flex items-center justify-between">
                            <span class="text-xs font-bold text-blue-800">🔗 Bukti Tautan (Evidence Link):</span>
                            <a href="{{ $complaint->evidence_link }}" target="_blank" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg transition shadow-sm">
                                Buka Bukti
                            </a>
                        </div>
                    @endif
                </div>

            </div>
        </div>

        <!-- Kolom Form Tanggapan (Kolom Kanan) -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-3xl p-6 shadow-sm space-y-6">
                <div>
                    <h2 class="text-base font-black text-slate-900 dark:text-zinc-100">Beri Tanggapan</h2>
                    <p class="text-xs text-slate-500 mt-1">Status dan tanggapan Anda akan dikirimkan langsung ke email peserta.</p>
                </div>

                <form action="{{ route('adminprogram.complaints.response', $complaint->id) }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Update Status</label>
                        <select name="status" required
                                class="w-full bg-slate-50 border border-slate-300 rounded-xl p-3 text-xs focus:ring-emerald-500 focus:border-emerald-500 font-bold">
                            <option value="processed" {{ $complaint->status === 'processed' ? 'selected' : '' }}>Diproses (Processed)</option>
                            <option value="resolved" {{ $complaint->status === 'resolved' ? 'selected' : '' }}>Selesai (Resolved)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tulis Tanggapan Resmi</label>
                        <textarea name="admin_response" rows="6" required placeholder="Tuliskan solusi, tanggapan, atau instruksi tindak lanjut untuk peserta..."
                                  class="w-full bg-slate-50 border border-slate-300 rounded-xl p-3 text-xs focus:ring-emerald-500 focus:border-emerald-500 font-medium">{{ $complaint->admin_response }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl shadow-md transition-all text-xs uppercase tracking-wider">
                        Kirim Tanggapan & Status
                    </button>
                </form>
            </div>
        </div>

    </div>

</div>
@endsection
