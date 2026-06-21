@extends('adminprogram.layouts.app')

@section('title', 'Buat Kelas Baru - Admin Program')

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <div class="mb-8">
        <h1 class="text-3xl font-black text-zinc-900 dark:text-zinc-100 tracking-tight">Buat Kelas Baru</h1>
        <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400 max-w-3xl">
            Lengkapi formulir di bawah ini untuk menjadwalkan kelas baru. Perhatikan petunjuk di bawah setiap kolom agar informasi yang disajikan kepada peserta akurat.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 dark:bg-red-950/20 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm animate-shake">
            <h3 class="text-sm font-bold text-red-800 dark:text-red-400">Terdapat kesalahan pada isian Anda:</h3>
            <ul class="mt-1.5 text-sm text-red-700 dark:text-red-300 list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('adminprogram.classes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200/80 dark:border-zinc-800/80 overflow-hidden transition-all">
            <div class="bg-zinc-50 dark:bg-zinc-800/50 px-6 py-4 border-b border-zinc-200/80 dark:border-zinc-800/80">
                <h2 class="text-base font-black text-zinc-800 dark:text-zinc-200 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-emerald-100 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-400 flex items-center justify-center text-xs font-black">1</span>
                    Identitas Kelas Utama
                </h2>
            </div>
            <div class="p-6 space-y-6">
                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-700 dark:text-zinc-300 mb-1.5">Program Master <span class="text-red-500">*</span></label>
                    <select name="program_id" required class="w-full px-4 py-2.5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-sm transition-all text-zinc-800 dark:text-zinc-200">
                        <option value="" disabled selected>-- Pilih Program yang menaungi kelas ini --</option>
                        @foreach($programs as $prog)
                            <option value="{{ $prog['id'] }}" {{ old('program_id') == $prog['id'] ? 'selected' : '' }}>
                                {{ $prog['name'] }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-2 text-xs text-zinc-400 dark:text-zinc-500">Kelas ini akan muncul secara eksklusif bagi peserta yang lulus di program yang Anda pilih.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-700 dark:text-zinc-300 mb-1.5">Judul / Nama Kelas <span class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Pengantar Konservasi Hutan"
                            class="w-full px-4 py-2.5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-sm transition-all text-zinc-800 dark:text-zinc-200 placeholder-zinc-400 dark:placeholder-zinc-600">
                        <p class="mt-2 text-xs text-zinc-400 dark:text-zinc-500">Gunakan judul yang jelas, padat, dan menarik bagi peserta.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-700 dark:text-zinc-300 mb-1.5">Banner / Flyer Kelas</label>
                        <input type="file" name="banner" accept="image/png, image/jpeg, image/jpg"
                            class="w-full px-3 py-1.5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl text-sm text-zinc-500 dark:text-zinc-400 file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 dark:file:bg-emerald-950/30 file:text-emerald-700 dark:file:text-emerald-400 hover:file:bg-emerald-100 dark:hover:file:bg-emerald-950/50 transition-all cursor-pointer">
                        <p class="mt-2 text-xs text-zinc-400 dark:text-zinc-500">Format JPG/PNG. Maksimal 2MB. Resolusi disarankan 16:9 (Landscape).</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-700 dark:text-zinc-300 mb-1.5">Deskripsi & Tujuan Kelas</label>
                    <textarea name="description" rows="4" placeholder="Jelaskan apa yang akan dipelajari di kelas ini..."
                        class="w-full px-4 py-2.5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-sm transition-all text-zinc-800 dark:text-zinc-200 placeholder-zinc-400 dark:placeholder-zinc-600">{{ old('description') }}</textarea>
                    <p class="mt-2 text-xs text-zinc-400 dark:text-zinc-500">Informasi detail tentang silabus atau poin-poin utama yang akan didiskusikan.</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200/80 dark:border-zinc-800/80 overflow-hidden transition-all">
            <div class="bg-zinc-50 dark:bg-zinc-800/50 px-6 py-4 border-b border-zinc-200/80 dark:border-zinc-800/80">
                <h2 class="text-base font-black text-zinc-800 dark:text-zinc-200 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-emerald-100 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-400 flex items-center justify-center text-xs font-black">2</span>
                    Waktu & Lokasi Pelaksanaan
                </h2>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-700 dark:text-zinc-300 mb-1.5">Tanggal Pelaksanaan <span class="text-red-500">*</span></label>
                        <input type="date" name="execution_date" value="{{ old('execution_date') }}" required
                            class="w-full px-4 py-2.5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-sm transition-all text-zinc-800 dark:text-zinc-200">
                        <p class="mt-2 text-xs text-zinc-400 dark:text-zinc-500">Status kelas menyesuaikan tanggal hari ini secara otomatis.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-700 dark:text-zinc-300 mb-1.5">Jam Mulai <span class="text-red-500">*</span></label>
                        <input type="time" name="start_time" value="{{ old('start_time') }}" required
                            class="w-full px-4 py-2.5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-sm transition-all text-zinc-800 dark:text-zinc-200">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-700 dark:text-zinc-300 mb-1.5">Jam Berakhir <span class="text-red-500">*</span></label>
                        <input type="time" name="end_time" value="{{ old('end_time') }}" required
                            class="w-full px-4 py-2.5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-sm transition-all text-zinc-800 dark:text-zinc-200">
                    </div>
                </div>

                <hr class="border-zinc-100 dark:border-zinc-800/80">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-700 dark:text-zinc-300 mb-1.5">Tipe Lokasi <span class="text-red-500">*</span></label>
                        <select name="location_type" required class="w-full px-4 py-2.5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-sm transition-all text-zinc-800 dark:text-zinc-200">
                            <option value="online" {{ old('location_type') == 'online' ? 'selected' : '' }}>Online (Daring)</option>
                            <option value="offline" {{ old('location_type') == 'offline' ? 'selected' : '' }}>Offline (Luring)</option>
                            <option value="hybrid" {{ old('location_type') == 'hybrid' ? 'selected' : '' }}>Hybrid (Keduanya)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-700 dark:text-zinc-300 mb-1.5">Detail Tempat / Platform</label>
                        <input type="text" name="location_details" value="{{ old('location_details') }}" placeholder="Cth: Aula Utama / Zoom Meeting"
                            class="w-full px-4 py-2.5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-sm transition-all text-zinc-800 dark:text-zinc-200 placeholder-zinc-400 dark:placeholder-zinc-600">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-700 dark:text-zinc-300 mb-1.5">Tautan Rapat (Opsional)</label>
                        <input type="url" name="zoom_link" value="{{ old('zoom_link') }}" placeholder="https://zoom.us/j/..."
                            class="w-full px-4 py-2.5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-sm transition-all text-zinc-800 dark:text-zinc-200 placeholder-zinc-400 dark:placeholder-zinc-600">
                        <p class="mt-2 text-xs text-zinc-400 dark:text-zinc-500">Jika diisi, tombol "Masuk Kelas" akan otomatis aktif pada portal peserta.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200/80 dark:border-zinc-800/80 overflow-hidden transition-all">
            <div class="bg-zinc-50 dark:bg-zinc-800/50 px-6 py-4 border-b border-zinc-200/80 dark:border-zinc-800/80 flex justify-between items-center gap-4">
                <h2 class="text-base font-black text-zinc-800 dark:text-zinc-200 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-emerald-100 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-400 flex items-center justify-center text-xs font-black">3</span>
                    Profil Narasumber / Pemateri
                </h2>
                <button type="button" onclick="addSpeaker()" class="text-xs font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/30 px-3 py-2 rounded-xl border border-emerald-100 dark:border-emerald-900/30 hover:bg-emerald-100 dark:hover:bg-emerald-950/60 transition-all">
                    + Tambah Pemateri
                </button>
            </div>
            <div class="p-6">
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-4">Anda dapat menambahkan lebih dari satu narasumber. Kosongkan jika kelas ini bersifat belajar mandiri tanpa pemateri.</p>
                <div id="speaker-container" class="space-y-4"></div>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-sm border border-zinc-200/80 dark:border-zinc-800/80 overflow-hidden transition-all">
            <div class="bg-zinc-50 dark:bg-zinc-800/50 px-6 py-4 border-b border-zinc-200/80 dark:border-zinc-800/80 flex justify-between items-center gap-4">
                <h2 class="text-base font-black text-zinc-800 dark:text-zinc-200 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-emerald-100 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-400 flex items-center justify-center text-xs font-black">4</span>
                    Konten Tambahan (Opsional)
                </h2>
                <button type="button" onclick="addContent()" class="text-xs font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/30 px-3 py-2 rounded-xl border border-emerald-100 dark:border-emerald-900/30 hover:bg-emerald-100 dark:hover:bg-emerald-950/60 transition-all">
                    + Tambah Konten Ekstra
                </button>
            </div>
            <div class="p-6">
                <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-4">Gunakan fitur ini untuk menyisipkan pengumuman ekstra, tautan bacaan eksternal, atau kode sematan materi.</p>
                <div id="content-container" class="space-y-4"></div>
            </div>
        </div>

        <div class="flex justify-end items-center pt-4 border-t border-zinc-100 dark:border-zinc-800/60">
            <a href="{{ route('adminprogram.classes.index') }}" class="px-6 py-3 border border-zinc-300 dark:border-zinc-700 text-zinc-700 dark:text-zinc-300 font-bold text-sm rounded-xl mr-4 hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-all">
                Batal
            </a>
            <button type="submit" class="px-8 py-3 bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-700 dark:hover:bg-emerald-600 text-white font-bold text-sm rounded-xl shadow-lg shadow-emerald-600/10 transition-all transform active:scale-[0.98]">
                Simpan & Terbitkan Kelas
            </button>
        </div>

    </form>
</div>

<script>
    let speakerIndex = 0;
    let contentIndex = 0;

    // JAVASCRIPT: FUNGSI TAMBAH NARASUMBER DENGAN DESAIN MODERN & DARK MODE
    function addSpeaker() {
        const container = document.getElementById('speaker-container');
        const html = `
            <div class="speaker-block p-5 border border-zinc-200 dark:border-zinc-800 rounded-2xl bg-zinc-50/50 dark:bg-zinc-800/20 relative shadow-sm transition-all animate-fadeIn">
                <button type="button" onclick="this.parentElement.remove()" class="absolute top-4 right-4 text-zinc-400 hover:text-red-500 dark:text-zinc-500 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/30 p-2 rounded-xl transition-all" title="Hapus Narasumber">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>

                <div class="mb-4 pr-8">
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-600 dark:text-zinc-400 mb-1.5">Pilih dari Narasumber Terdaftar</label>
                    <select name="speakers[${speakerIndex}][speaker_id]" onchange="selectMasterSpeaker(this)" class="w-full px-3 py-2 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-zinc-800 dark:text-zinc-200 transition-all">
                        <option value="">-- Input Baru / Manual --</option>
                        @foreach($speakers as $spk)
                            <option value="{{ $spk->id }}" data-name="{{ $spk->name }}" data-bio="{{ $spk->bio }}" data-instagram="{{ $spk->social_media['instagram'] ?? '' }}" data-linkedin="{{ $spk->social_media['linkedin'] ?? '' }}">{{ $spk->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 pr-8">
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-600 dark:text-zinc-400 mb-1.5">Nama Narasumber <span class="text-red-500">*</span></label>
                        <input type="text" name="speakers[${speakerIndex}][name]" required class="speaker-name w-full px-3 py-2 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-zinc-800 dark:text-zinc-200 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-600 dark:text-zinc-400 mb-1.5">Foto Profil</label>
                        <input type="file" name="speakers[${speakerIndex}][photo]" accept="image/*" class="speaker-photo w-full px-2 py-1.5 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl text-xs text-zinc-500 dark:text-zinc-400 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-emerald-50 dark:file:bg-emerald-950/30 file:text-emerald-700 dark:file:text-emerald-400 font-bold transition-all cursor-pointer">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-600 dark:text-zinc-400 mb-1.5">Biografi / Deskripsi Singkat</label>
                    <textarea name="speakers[${speakerIndex}][bio]" rows="2" placeholder="Tulis kepakaran atau latar belakang singkat..." class="speaker-bio w-full px-3 py-2 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-zinc-800 dark:text-zinc-200 placeholder-zinc-400 dark:placeholder-zinc-600 transition-all"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white dark:bg-zinc-800/40 p-4 rounded-xl border border-zinc-200/50 dark:border-zinc-800/80">
                    <div>
                        <label class="block text-xs font-bold text-zinc-600 dark:text-zinc-400 mb-1.5">Username Instagram (Opsional)</label>
                        <input type="text" name="speakers[${speakerIndex}][social][instagram]" placeholder="Cth: @johndoe" class="speaker-instagram w-full px-3 py-2 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl text-sm text-zinc-800 dark:text-zinc-200 placeholder-zinc-400 dark:placeholder-zinc-600 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-600 dark:text-zinc-400 mb-1.5">Link LinkedIn (Opsional)</label>
                        <input type="url" name="speakers[${speakerIndex}][social][linkedin]" placeholder="https://linkedin.com/in/..." class="speaker-linkedin w-full px-3 py-2 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl text-sm text-zinc-800 dark:text-zinc-200 placeholder-zinc-400 dark:placeholder-zinc-600 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        speakerIndex++;
    }

    function selectMasterSpeaker(selectEl) {
        const option = selectEl.options[selectEl.selectedIndex];
        const block = selectEl.closest('.speaker-block');
        
        const nameInput = block.querySelector('.speaker-name');
        const bioInput = block.querySelector('.speaker-bio');
        const photoInput = block.querySelector('.speaker-photo');
        const igInput = block.querySelector('.speaker-instagram');
        const liInput = block.querySelector('.speaker-linkedin');

        if (selectEl.value !== "") {
            // Selected master speaker
            nameInput.value = option.getAttribute('data-name');
            bioInput.value = option.getAttribute('data-bio') || '';
            igInput.value = option.getAttribute('data-instagram') || '';
            liInput.value = option.getAttribute('data-linkedin') || '';
            
            // Make inputs read-only
            nameInput.readOnly = true;
            bioInput.readOnly = true;
            igInput.readOnly = true;
            liInput.readOnly = true;
            photoInput.disabled = true;

            nameInput.classList.add('bg-zinc-100', 'dark:bg-zinc-800/40');
            bioInput.classList.add('bg-zinc-100', 'dark:bg-zinc-800/40');
            igInput.classList.add('bg-zinc-100', 'dark:bg-zinc-800/40');
            liInput.classList.add('bg-zinc-100', 'dark:bg-zinc-800/40');
        } else {
            // Manual Input
            nameInput.value = '';
            bioInput.value = '';
            igInput.value = '';
            liInput.value = '';

            nameInput.readOnly = false;
            bioInput.readOnly = false;
            igInput.readOnly = false;
            liInput.readOnly = false;
            photoInput.disabled = false;

            nameInput.classList.remove('bg-zinc-100', 'dark:bg-zinc-800/40');
            bioInput.classList.remove('bg-zinc-100', 'dark:bg-zinc-800/40');
            igInput.classList.remove('bg-zinc-100', 'dark:bg-zinc-800/40');
            liInput.classList.remove('bg-zinc-100', 'dark:bg-zinc-800/40');
        }
    }

    // JAVASCRIPT: FUNGSI TAMBAH KONTEN EKSTRA DENGAN DESAIN MODERN & DARK MODE
    function addContent() {
        const container = document.getElementById('content-container');
        const html = `
            <div class="p-4 border border-emerald-100 dark:border-emerald-900/30 rounded-2xl bg-emerald-50/10 dark:bg-emerald-950/10 relative flex flex-col md:flex-row gap-4 items-start shadow-sm animate-fadeIn">

                <div class="w-full md:w-1/4">
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-600 dark:text-zinc-400 mb-1.5">Jenis Konten</label>
                    <select name="additional_content[\${contentIndex}][type]" required class="w-full px-3 py-2 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-zinc-800 dark:text-zinc-200 transition-all">
                        <option value="text">Teks / Pengumuman</option>
                        <option value="link">Tautan Luar / Referensi</option>
                        <option value="video">Embed Video</option>
                    </select>
                </div>

                <div class="w-full md:w-1/4">
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-600 dark:text-zinc-400 mb-1.5">Judul Konten</label>
                    <input type="text" name="additional_content[\${contentIndex}][title]" required placeholder="Cth: Catatan Pra-Kelas" class="w-full px-3 py-2 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-zinc-800 dark:text-zinc-200 placeholder-zinc-400 dark:placeholder-zinc-600 transition-all">
                </div>

                <div class="w-full md:w-2/4">
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-zinc-600 dark:text-zinc-400 mb-1.5">Isi Konten / URL</label>
                    <div class="flex gap-2">
                        <input type="text" name="additional_content[\${contentIndex}][content]" required placeholder="Ketik isi pesan atau masukkan tautan materi..." class="w-full px-3 py-2 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 text-zinc-800 dark:text-zinc-200 placeholder-zinc-400 dark:placeholder-zinc-600 transition-all">
                        <button type="button" onclick="this.parentElement.parentElement.parentElement.remove()" class="bg-red-50 hover:bg-red-100 dark:bg-red-950/20 dark:hover:bg-red-950/50 text-red-600 dark:text-red-400 px-3.5 py-2 rounded-xl transition-all font-bold text-sm border border-red-100 dark:border-red-900/30" title="Hapus Konten">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        contentIndex++;
    }

    // Inisialisasi: Tampilkan 1 Form Narasumber kosong saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        addSpeaker();
    });
</script>
@endsection
