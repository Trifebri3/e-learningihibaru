@extends('adminprogram.layouts.app')
@section('title', 'Tambah Resource Program - Admin Program')

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <!-- HEADER & BACK LINK -->
    <div class="mb-8">
        <a href="{{ route('adminprogram.programs.resources.index', $program['id']) }}" 
           class="inline-flex items-center text-xs font-extrabold text-emerald-600 dark:text-emerald-450 bg-emerald-50 dark:bg-emerald-950/30 px-3 py-2 rounded-xl border border-emerald-100 dark:border-emerald-900/30 hover:bg-emerald-100 dark:hover:bg-emerald-950/60 transition-all">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
            </svg>
            Batal & Kembali
        </a>
        <h1 class="text-3xl font-black text-zinc-900 dark:text-zinc-100 tracking-tight mt-3">Buat Bundle Resource Program</h1>
        <p class="mt-2 text-sm text-zinc-650 dark:text-zinc-400">
            Program: <span class="font-extrabold text-emerald-600 dark:text-emerald-400 uppercase">{{ $program['name'] ?? $program['program_name'] ?? '' }}</span>
        </p>
    </div>

    <!-- ERROR VALIDATION -->
    @if ($errors->any())
        <div class="mb-6 bg-red-50 dark:bg-red-950/20 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
            <h3 class="text-sm font-bold text-red-800 dark:text-red-400">Terdapat kesalahan pada isian Anda:</h3>
            <ul class="mt-1.5 text-xs text-red-750 dark:text-red-350 list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM UTAMA -->
    <form action="{{ route('adminprogram.programs.resources.store', $program['id']) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <!-- SECTION 1: IDENTITAS BUNDLE -->
        <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200/80 dark:border-zinc-800/80 overflow-hidden">
            <div class="bg-zinc-50 dark:bg-zinc-800/50 px-6 py-4 border-b border-zinc-200/80 dark:border-zinc-800/80">
                <h2 class="text-base font-black text-zinc-800 dark:text-zinc-200 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-emerald-100 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-400 flex items-center justify-center text-xs font-black">1</span>
                    Identitas Kumpulan / Bundle
                </h2>
            </div>
            <div class="p-6 space-y-6">
                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-700 dark:text-zinc-300 mb-1.5">Judul Patch / Kumpulan <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Modul & E-Book Referensi Program" 
                           class="w-full px-4 py-2.5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-sm transition-all text-zinc-800 dark:text-zinc-200 placeholder-zinc-400 dark:placeholder-zinc-650">
                    <p class="mt-2 text-xs text-zinc-400 dark:text-zinc-500">Judul ini akan menjadi nama kategori yang muncul pada dashboard peserta.</p>
                </div>
                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-700 dark:text-zinc-300 mb-1.5">Deskripsi Singkat (Opsional)</label>
                    <textarea name="description" rows="3" placeholder="Berikan deskripsi singkat mengenai isi bundle resource ini..." 
                              class="w-full px-4 py-2.5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-sm transition-all text-zinc-800 dark:text-zinc-200 placeholder-zinc-400 dark:placeholder-zinc-650">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <!-- SECTION 2: DAFTAR ITEM BUNDLE -->
        <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200/80 dark:border-zinc-800/80 overflow-hidden">
            <div class="bg-zinc-50 dark:bg-zinc-800/50 px-6 py-4 border-b border-zinc-200/80 dark:border-zinc-800/80 flex justify-between items-center gap-4">
                <h2 class="text-base font-black text-zinc-800 dark:text-zinc-200 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-emerald-100 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-400 flex items-center justify-center text-xs font-black">2</span>
                    Isi Bundle (Daftar File & Link)
                </h2>
            </div>
            
            <div class="p-6 space-y-6">
                <!-- Dynamic Items Container -->
                <div id="items-container" class="space-y-4"></div>

                <!-- Control Buttons to Add Items -->
                <div class="flex flex-col sm:flex-row gap-3 justify-center bg-zinc-50 dark:bg-zinc-950/20 p-4 border border-zinc-150 dark:border-zinc-800/50 rounded-2xl">
                    <button type="button" onclick="addItem('file')" 
                            class="inline-flex items-center justify-center px-4 py-2.5 bg-rose-550 hover:bg-rose-600 text-white text-xs font-bold rounded-xl shadow transition duration-200">
                        <span class="mr-1.5">📄</span> + Tambah Dokumen (Upload)
                    </button>
                    <button type="button" onclick="addItem('link')" 
                            class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-550 hover:bg-blue-600 text-white text-xs font-bold rounded-xl shadow transition duration-200">
                        <span class="mr-1.5">🔗</span> + Tambah Tautan (Link Web)
                    </button>
                </div>
            </div>
        </div>

        <!-- BUTTON ACTIONS -->
        <div class="flex justify-end items-center pt-4 border-t border-zinc-100 dark:border-zinc-800/60">
            <a href="{{ route('adminprogram.programs.resources.index', $program['id']) }}" 
               class="px-6 py-3 border border-zinc-300 dark:border-zinc-700 text-zinc-700 dark:text-zinc-300 font-bold text-sm rounded-xl mr-4 hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-all">
                Batal
            </a>
            <button type="submit" 
                    class="px-8 py-3 bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-700 dark:hover:bg-emerald-600 text-white font-bold text-sm rounded-xl shadow-lg shadow-emerald-600/10 transition-all transform active:scale-[0.98]">
                Simpan Bundle Resource
            </button>
        </div>

    </form>
</div>

<script>
    let iIndex = 0;
    
    function addItem(type) {
        const container = document.getElementById('items-container');
        const badgeColor = type === 'file' ? 'bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400' : 'bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400';
        const typeLabel = type === 'file' ? 'Dokumen' : 'Tautan';
        const typeEmoji = type === 'file' ? '📄' : '🔗';

        let html = `
            <div class="relative group p-5 border border-zinc-200 dark:border-zinc-800 rounded-2xl bg-zinc-50/50 dark:bg-zinc-800/20 shadow-sm transition-all animate-fadeIn flex flex-col md:flex-row gap-5 items-start md:items-center">
                <input type="hidden" name="items[${iIndex}][type]" value="${type}">
                
                <!-- Remove Button -->
                <button type="button" onclick="this.parentElement.remove()" 
                        class="absolute top-4 right-4 text-zinc-400 hover:text-red-500 dark:text-zinc-500 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/30 p-2 rounded-xl transition-all" 
                        title="Hapus Item">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>

                <!-- Type Icon Indicator -->
                <div class="flex-shrink-0 w-10 h-10 rounded-xl flex items-center justify-center text-sm shadow-sm ${badgeColor}">
                    ${typeEmoji}
                </div>

                <!-- Name Input -->
                <div class="w-full md:w-1/3">
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-zinc-550 dark:text-zinc-400 mb-1.5">Nama ${typeLabel} <span class="text-red-500">*</span></label>
                    <input type="text" name="items[${iIndex}][name]" required 
                           placeholder="Cth: ${type === 'file' ? 'Buku Panduan PDF' : 'Tautan Dashboard Utama'}" 
                           class="w-full px-3 py-2 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-zinc-800 dark:text-zinc-200 placeholder-zinc-400 dark:placeholder-zinc-650 transition-all">
                </div>

                <!-- Content Link or File Input -->
                <div class="w-full md:w-2/3 pr-8">
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-zinc-550 dark:text-zinc-400 mb-1.5">
                        ${type === 'file' ? 'Pilih File (PDF/Doc/Img) *' : 'URL / Link Tujuan *'}
                    </label>
                    ${type === 'file'
                        ? `<input type="file" name="items[${iIndex}][file]" required 
                                  class="w-full px-3 py-1.5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl text-xs text-zinc-500 dark:text-zinc-400 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-emerald-50 dark:file:bg-emerald-950/30 file:text-emerald-700 dark:file:text-emerald-400 transition-all cursor-pointer">`
                        : `<input type="url" name="items[${iIndex}][url]" required 
                                  placeholder="https://example.com" 
                                  class="w-full px-3 py-2 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-zinc-800 dark:text-zinc-200 placeholder-zinc-400 dark:placeholder-zinc-650 transition-all">`
                    }
                </div>
            </div>`;
            
        container.insertAdjacentHTML('beforeend', html);
        iIndex++;
    }

    // Default item to start with when page loaded
    document.addEventListener('DOMContentLoaded', () => addItem('file'));
</script>
@endsection
