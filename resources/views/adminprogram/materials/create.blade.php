@extends('adminprogram.layouts.app')

@section('title', 'Buat Materi Baru')

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <div class="mb-6">
        <a href="{{ route('adminprogram.classes.materials.index', $courseClass->id) }}" class="text-sm font-bold text-blue-600 hover:text-blue-800">&larr; Batal & Kembali</a>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-2">Buat Modul Materi</h1>
        <p class="mt-1 text-sm text-slate-600">Menambahkan materi untuk kelas: <span class="font-bold">{{ $courseClass->title }}</span></p>
    </div>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 p-4 rounded-xl text-sm text-red-700 font-medium">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('adminprogram.classes.materials.store', $courseClass->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="md:col-span-3">
                    <label class="block text-sm font-bold text-slate-700 mb-1">Judul Modul <span class="text-red-500">*</span></label>
                    <input type="text" name="title" required placeholder="Contoh: Bab 1 - Pengantar" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-blue-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Urutan Ke- <span class="text-red-500">*</span></label>
                    <input type="number" name="order_number" required value="{{ $nextOrder }}" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-blue-500 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Ringkasan Singkat (Opsional)</label>
                <textarea name="brief_summary" rows="2" placeholder="Satu atau dua kalimat tentang modul ini..." class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-blue-500 text-sm"></textarea>
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_mandatory" id="is_mandatory" value="1" checked class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                <label for="is_mandatory" class="ml-2 block text-sm font-bold text-slate-700">Wajib Dibaca / Diselesaikan (Anti-Skip Aktif)</label>
            </div>
        </div>

        <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200">
            <h2 class="text-lg font-bold text-slate-900 mb-1">Penyusun Konten (Block Builder)</h2>
            <p class="text-sm text-slate-500 mb-6">Tambahkan blok materi secara berurutan. Peserta akan membacanya dari atas ke bawah.</p>

            <div id="blocks-container" class="space-y-4 mb-6">
                @if(old('blocks') && is_array(old('blocks')))
                    @foreach(old('blocks') as $index => $block)
                        @php
                            $theme = 'slate'; $label = 'Blok';
                            if($block['type'] == 'subtitle') { $theme = 'slate'; $label = 'Sub Judul (H2)'; }
                            if($block['type'] == 'text') { $theme = 'blue'; $label = 'Teks Paragraf'; }
                            if($block['type'] == 'image') { $theme = 'emerald'; $label = 'Gambar / Ilustrasi'; }
                            if($block['type'] == 'video') { $theme = 'purple'; $label = 'Video MP4 (Lokal)'; }
                            if($block['type'] == 'audio') { $theme = 'amber'; $label = 'Audio / Voice Note'; }
                            if($block['type'] == 'youtube') { $theme = 'red'; $label = 'Video YouTube'; }
                            if($block['type'] == 'link') { $theme = 'indigo'; $label = 'Tautan / Link'; }
                        @endphp

                        <div class="relative bg-white p-5 rounded-xl border border-{{ $theme }}-200 shadow-sm group">
                            <input type="hidden" name="blocks[{{ $index }}][type]" value="{{ $block['type'] }}">

                            <div class="flex justify-between items-center mb-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-bold bg-{{ $theme }}-100 text-{{ $theme }}-700 uppercase tracking-wider">
                                    {{ $label }}
                                </span>
                                <button type="button" onclick="removeBlock(this)" class="text-red-500 hover:bg-red-50 px-2 py-1 rounded text-xs font-bold transition">Hapus Blok</button>
                            </div>

                            @if($block['type'] == 'subtitle')
                                <input type="text" name="blocks[{{ $index }}][content]" value="{{ $block['content'] ?? '' }}" required placeholder="Ketik sub judul di sini..." class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm font-bold text-slate-900 focus:ring-slate-500">

                            @elseif($block['type'] == 'text')
                                <textarea name="blocks[{{ $index }}][content]" required rows="4" placeholder="Ketik isi materi paragraf di sini..." class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-blue-500">{{ $block['content'] ?? '' }}</textarea>

                            @elseif($block['type'] == 'image')
                                <input type="file" name="blocks[{{ $index }}][file]" required accept="image/*" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm mb-2">
                                <input type="text" name="blocks[{{ $index }}][caption]" value="{{ $block['caption'] ?? '' }}" placeholder="Caption/Sumber gambar (Opsional)" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm">

                            @elseif($block['type'] == 'video')
                                <input type="file" name="blocks[{{ $index }}][file]" required accept="video/mp4,video/webm" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm mb-1">
                                <p class="text-xs text-slate-500 font-medium">Format: MP4. Wajib diselesaikan oleh peserta sebelum bisa lanjut.</p>

                            @elseif($block['type'] == 'youtube')
                                <input type="url" name="blocks[{{ $index }}][url]" value="{{ $block['url'] ?? '' }}" required placeholder="Contoh: https://www.youtube.com/watch?v=..." class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm mb-1 focus:ring-red-500">
                                <p class="text-xs text-slate-500 font-medium">Masukkan link YouTube. Sangat disarankan karena menghemat ruang server Anda.</p>

                            @elseif($block['type'] == 'audio')
                                <input type="file" name="blocks[{{ $index }}][file]" required accept="audio/mpeg,audio/mp3,audio/wav" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm mb-1">
                                <p class="text-xs text-slate-500 font-medium">Format: MP3. Sangat cocok untuk penjelasan lisan / podcast singkat.</p>

                            @elseif($block['type'] == 'link')
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label class="text-xs font-bold text-slate-700">URL Link <span class="text-red-500">*</span></label>
                                        <input type="url" name="blocks[{{ $index }}][url]" value="{{ $block['url'] ?? '' }}" required placeholder="Contoh: https://example.com" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-indigo-500">
                                    </div>
                                    <div>
                                        <label class="text-xs font-bold text-slate-700">Label Link (Opsional)</label>
                                        <input type="text" name="blocks[{{ $index }}][label]" value="{{ $block['label'] ?? '' }}" placeholder="Contoh: Buka Website Resmi" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-indigo-500">
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="flex flex-wrap gap-3 p-4 bg-white rounded-xl border border-dashed border-slate-300 justify-center items-center">
                <span class="text-sm font-bold text-slate-400 w-full text-center mb-1">Pilih Tipe Konten:</span>
                <button type="button" onclick="addBlock('subtitle')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-lg transition">+ Sub Judul</button>
                <button type="button" onclick="addBlock('text')" class="px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 text-sm font-bold rounded-lg transition">+ Teks Paragraf</button>
                <button type="button" onclick="addBlock('image')" class="px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-sm font-bold rounded-lg transition">+ Gambar</button>
                <button type="button" onclick="addBlock('video')" class="px-4 py-2 bg-purple-50 hover:bg-purple-100 text-purple-700 text-sm font-bold rounded-lg transition">+ Video Lokal</button>
                <button type="button" onclick="addBlock('youtube')" class="px-4 py-2 bg-red-50 hover:bg-red-100 text-red-700 text-sm font-bold rounded-lg transition border border-red-200 shadow-sm">+ Embed YouTube</button>
                <button type="button" onclick="addBlock('audio')" class="px-4 py-2 bg-amber-50 hover:bg-amber-100 text-amber-700 text-sm font-bold rounded-lg transition">+ Audio</button>
                <button type="button" onclick="addBlock('link')" class="px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-sm font-bold rounded-lg transition border border-indigo-200 shadow-sm">+ Tautan / Link</button>
            </div>
        </div>

        <div class="flex justify-end pt-4">
            <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg transition">Simpan Modul Materi</button>
        </div>
    </form>
</div>

<script>
    let blockIndex = {{ (old('blocks') && is_array(old('blocks'))) ? count(old('blocks')) : 0 }};

    function reindexBlocks() {
        const container = document.getElementById('blocks-container');
        if (!container) return;
        
        let newIndex = 0;
        container.querySelectorAll(':scope > div').forEach((blockEl) => {
            blockEl.querySelectorAll('input, textarea, select').forEach((inputEl) => {
                let name = inputEl.getAttribute('name');
                if (name) {
                    let newName = name.replace(/blocks\[\d+\]/, 'blocks[' + newIndex + ']');
                    inputEl.setAttribute('name', newName);
                }
            });
            newIndex++;
        });
        blockIndex = newIndex;
    }

    function removeBlock(buttonEl) {
        buttonEl.closest('.relative.bg-white').remove();
        reindexBlocks();
    }

    function addBlock(type) {
        const container = document.getElementById('blocks-container');
        let blockHtml = '';
        let themeColor = '';
        let titleLabel = '';

        // Tentukan UI berdasarkan Tipe
        if(type === 'subtitle') { themeColor = 'slate'; titleLabel = 'Sub Judul (H2)'; }
        if(type === 'text') { themeColor = 'blue'; titleLabel = 'Teks Paragraf'; }
        if(type === 'image') { themeColor = 'emerald'; titleLabel = 'Gambar / Ilustrasi'; }
        if(type === 'video') { themeColor = 'purple'; titleLabel = 'Video MP4 (Lokal)'; }
        if(type === 'youtube') { themeColor = 'red'; titleLabel = 'Video YouTube'; }
        if(type === 'audio') { themeColor = 'amber'; titleLabel = 'Audio / Voice Note'; }
        if(type === 'link') { themeColor = 'indigo'; titleLabel = 'Tautan / Link'; }

        // Struktur Dasar Card
        blockHtml += `
        <div class="relative bg-white p-5 rounded-xl border border-${themeColor}-200 shadow-sm group">
            <input type="hidden" name="blocks[${blockIndex}][type]" value="${type}">

            <div class="flex justify-between items-center mb-3">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-bold bg-${themeColor}-100 text-${themeColor}-700 uppercase tracking-wider">
                    ${titleLabel}
                </span>
                <button type="button" onclick="removeBlock(this)" class="text-red-500 hover:bg-red-50 px-2 py-1 rounded text-xs font-bold transition">Hapus Blok</button>
            </div>
        `;

        // Input Spesifik Berdasarkan Tipe
        if (type === 'subtitle') {
            blockHtml += `<input type="text" name="blocks[${blockIndex}][content]" required placeholder="Ketik sub judul di sini..." class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm font-bold text-slate-900 focus:ring-${themeColor}-500">`;
        }
        else if (type === 'text') {
            blockHtml += `<textarea name="blocks[${blockIndex}][content]" required rows="4" placeholder="Ketik isi materi paragraf di sini... (Bisa pakai tag HTML dasar seperti <b>, <i>, <br> jika paham)" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-${themeColor}-500"></textarea>`;
        }
        else if (type === 'image') {
            blockHtml += `
                <input type="file" name="blocks[${blockIndex}][file]" required accept="image/*" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm mb-2">
                <input type="text" name="blocks[${blockIndex}][caption]" placeholder="Caption/Sumber gambar (Opsional)" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm">
            `;
        }
        else if (type === 'video') {
            blockHtml += `
                <input type="file" name="blocks[${blockIndex}][file]" required accept="video/mp4,video/webm" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm mb-1">
                <p class="text-xs text-slate-500 font-medium">Format: MP4. Wajib diselesaikan oleh peserta sebelum bisa lanjut.</p>
            `;
        }
        else if (type === 'youtube') {
            blockHtml += `
                <input type="url" name="blocks[${blockIndex}][url]" required placeholder="Contoh: https://www.youtube.com/watch?v=..." class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm mb-1 focus:ring-${themeColor}-500">
                <p class="text-xs text-slate-500 font-medium">Masukkan link YouTube. Sangat disarankan karena menghemat ruang server Anda.</p>
            `;
        }
        else if (type === 'audio') {
            blockHtml += `
                <input type="file" name="blocks[${blockIndex}][file]" required accept="audio/mpeg,audio/mp3,audio/wav" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm mb-1">
                <p class="text-xs text-slate-500 font-medium">Format: MP3. Sangat cocok untuk penjelasan lisan / podcast singkat.</p>
            `;
        }
        else if (type === 'link') {
            blockHtml += `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-bold text-slate-700">URL Link <span class="text-red-500">*</span></label>
                        <input type="url" name="blocks[${blockIndex}][url]" required placeholder="Contoh: https://example.com" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-${themeColor}-500">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-700">Label Link (Opsional)</label>
                        <input type="text" name="blocks[${blockIndex}][label]" placeholder="Contoh: Buka Website Resmi" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-${themeColor}-500">
                    </div>
                </div>
            `;
        }

        blockHtml += `</div>`;
        container.insertAdjacentHTML('beforeend', blockHtml);
        blockIndex++;
    }

    // Tambahkan 1 teks kosong otomatis saat pertama dimuat jika belum ada block
    document.addEventListener('DOMContentLoaded', () => { 
        if (blockIndex === 0) {
            addBlock('text'); 
        }
        
        document.querySelector('form').addEventListener('submit', function(e) {
            reindexBlocks();
        });
    });
</script>
@endsection
