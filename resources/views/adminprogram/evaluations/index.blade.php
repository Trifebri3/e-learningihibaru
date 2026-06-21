@extends('adminprogram.layouts.app')

@section('title', 'Manajemen Evaluasi')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight">Evaluasi Program & Kelas</h1>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 font-medium">Buat dan kelola formulir kuesioner evaluasi fleksibel mirip Google Forms untuk peserta.</p>
        </div>
        <a href="{{ route('adminprogram.evaluations.create') }}" 
           class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Evaluasi
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-900/50 rounded-2xl flex items-center gap-3">
            <span class="text-emerald-600 dark:text-emerald-400 text-lg">✅</span>
            <p class="text-xs font-extrabold text-emerald-800 dark:text-emerald-300">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Table Card -->
    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-zinc-100 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950/20 text-zinc-400 dark:text-zinc-500">
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider">Judul Evaluasi</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider">Target</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider text-center">Jumlah Pertanyaan</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider text-center">Tanggapan</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider text-center">Sifat</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800/50">
                    @forelse($evaluations as $eval)
                        <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-950/10 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-extrabold text-zinc-900 dark:text-zinc-100 text-sm truncate max-w-xs">{{ $eval->title }}</div>
                                @if($eval->description)
                                    <div class="text-[10px] text-zinc-405 dark:text-zinc-550 truncate max-w-xs mt-0.5">{{ $eval->description }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($eval->target_type === 'program')
                                    @php
                                        $pName = $programsMap[$eval->target_id]['name'] ?? $programsMap[$eval->target_id]['program_name'] ?? 'Program #' . $eval->target_id;
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-blue-50 dark:bg-blue-950/30 text-blue-700 dark:text-blue-400 font-black text-[9px] uppercase tracking-wider rounded-lg">
                                        📁 Program: {{ $pName }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-purple-50 dark:bg-purple-950/30 text-purple-700 dark:text-purple-400 font-black text-[9px] uppercase tracking-wider rounded-lg">
                                        🏫 Kelas: {{ $eval->getTargetName() }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center font-bold text-zinc-700 dark:text-zinc-300 text-sm">
                                {{ $eval->questions_count }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('adminprogram.evaluations.responses', $eval->id) }}" 
                                   class="font-black text-sm text-emerald-600 dark:text-emerald-400 hover:underline">
                                    {{ $eval->responses_count }} Respon
                                </a>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($eval->is_mandatory)
                                    <span class="inline-flex px-2.5 py-0.5 bg-rose-50 dark:bg-rose-950/20 text-rose-700 dark:text-rose-400 font-black text-[9px] uppercase tracking-wider rounded-md">
                                        Wajib
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 bg-zinc-100 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 font-black text-[9px] uppercase tracking-wider rounded-md">
                                        Opsional
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('adminprogram.evaluations.questions', $eval->id) }}" 
                                       class="px-3 py-2 bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-350 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 hover:text-emerald-700 dark:hover:text-emerald-400 font-black text-[10px] uppercase tracking-wider rounded-xl transition-all shadow-sm">
                                        ⚙️ Kelola Soal
                                    </a>
                                    <a href="{{ route('adminprogram.evaluations.responses', $eval->id) }}" 
                                       class="px-3 py-2 bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-350 hover:bg-blue-50 dark:hover:bg-blue-950/30 hover:text-blue-700 dark:hover:text-blue-400 font-black text-[10px] uppercase tracking-wider rounded-xl transition-all shadow-sm">
                                        📊 Respon
                                    </a>
                                    <a href="{{ route('adminprogram.evaluations.edit', $eval->id) }}" 
                                       class="p-2 text-zinc-400 dark:text-zinc-500 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">
                                        ✏️
                                    </a>
                                    <form action="{{ route('adminprogram.evaluations.destroy', $eval->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus evaluasi ini beserta seluruh pertanyaan dan jawaban responden di dalamnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-zinc-400 dark:text-zinc-500 hover:text-rose-600 dark:hover:text-rose-455 transition-colors">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center border-dashed">
                                <div class="text-zinc-450 dark:text-zinc-550 font-bold italic">Belum ada formulir evaluasi yang dibuat.</div>
                                <p class="text-[10px] text-zinc-400 dark:text-zinc-500 mt-1 uppercase">Klik tombol "Tambah Evaluasi" di atas untuk memulai.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($evaluations instanceof \Illuminate\Pagination\LengthAwarePaginator && $evaluations->hasPages())
            <div class="p-4 border-t border-zinc-100 dark:border-zinc-800 bg-zinc-50/20 dark:bg-zinc-950/10">
                {{ $evaluations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
