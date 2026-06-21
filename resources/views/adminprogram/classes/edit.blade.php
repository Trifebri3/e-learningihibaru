@extends('adminprogram.layouts.app')

@section('title', 'Edit Kelas - Admin Program')

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <div class="mb-8 flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Edit Kelas</h1>
            <p class="mt-2 text-sm text-slate-600">Perbarui informasi kelas <b>{{ $courseClass->title }}</b>.</p>
        </div>
        <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-bold bg-blue-100 text-blue-700">
            Status: {{ $courseClass->status }}
        </span>
    </div>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-md">
            <ul class="text-sm text-red-700 list-disc list-inside">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('adminprogram.classes.update', $courseClass->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT') <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="bg-slate-50 px-6 py-4 border-b border-slate-200">
                <h2 class="text-lg font-bold text-slate-900">1. Identitas Kelas Utama</h2>
            </div>
            <div class="p-6 space-y-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Program Master <span class="text-red-500">*</span></label>
                    <select name="program_id" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-blue-500 text-sm">
                        @foreach($programs as $prog)
                            <option value="{{ $prog['id'] }}" {{ $courseClass->program_id == $prog['id'] ? 'selected' : '' }}>
                                {{ $prog['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Judul / Nama Kelas <span class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $courseClass->title) }}" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Update Banner (Opsional)</label>
                        <input type="file" name="banner" accept="image/*" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                        @if($courseClass->banner_path)
                            <p class="mt-1 text-xs text-blue-600 font-medium">Banner saat ini sudah terpasang. Upload jika ingin mengganti.</p>
                        @endif
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Deskripsi Kelas</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm">{{ old('description', $courseClass->description) }}</textarea>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="bg-slate-50 px-6 py-4 border-b border-slate-200">
                <h2 class="text-lg font-bold text-slate-900">2. Waktu & Lokasi Pelaksanaan</h2>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
                        <input type="date" name="execution_date" value="{{ old('execution_date', $courseClass->execution_date->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Jam Mulai <span class="text-red-500">*</span></label>
                        <input type="time" name="start_time" value="{{ old('start_time', \Carbon\Carbon::parse($courseClass->start_time)->format('H:i')) }}" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Jam Berakhir <span class="text-red-500">*</span></label>
                        <input type="time" name="end_time" value="{{ old('end_time', \Carbon\Carbon::parse($courseClass->end_time)->format('H:i')) }}" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm">
                    </div>
                </div>
                <hr class="border-slate-100">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Tipe Lokasi</label>
                        <select name="location_type" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm">
                            <option value="online" {{ $courseClass->location_type == 'online' ? 'selected' : '' }}>Online</option>
                            <option value="offline" {{ $courseClass->location_type == 'offline' ? 'selected' : '' }}>Offline</option>
                            <option value="hybrid" {{ $courseClass->location_type == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Detail Tempat</label>
                        <input type="text" name="location_details" value="{{ old('location_details', $courseClass->location_details) }}" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Link Zoom</label>
                        <input type="url" name="zoom_link" value="{{ old('zoom_link', $courseClass->zoom_link) }}" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm">
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="bg-slate-50 px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                <h2 class="text-lg font-bold text-slate-900">3. Narasumber</h2>
                <button type="button" onclick="addSpeaker()" class="text-sm font-bold text-blue-600 bg-blue-50 px-3 py-1.5 rounded-lg border border-blue-200 hover:bg-blue-100">
                    + Tambah Narasumber
                </button>
            </div>
            <div class="p-6">
                <div id="speaker-container" class="space-y-4">
                    @foreach($courseClass->speakers as $index => $speaker)
                        @php
                            $isLinked = !empty($speaker->speaker_id);
                            $readOnlyAttr = $isLinked ? 'readonly' : '';
                            $disabledAttr = $isLinked ? 'disabled' : '';
                            $inputBgClass = $isLinked ? 'bg-slate-100' : '';
                        @endphp
                        <div class="speaker-block p-5 border border-slate-200 rounded-xl bg-white relative shadow-sm group">
                            <input type="hidden" name="speakers[{{ $index }}][id]" value="{{ $speaker->id }}">

                            <button type="button" onclick="this.parentElement.remove()" class="absolute top-3 right-3 text-red-500 hover:bg-red-50 p-1.5 rounded-lg">
                                X
                            </button>

                            <div class="mb-4 pr-8">
                                <label class="block text-xs font-bold text-slate-700 mb-1">Pilih dari Narasumber Terdaftar (Atau Input Baru)</label>
                                <select name="speakers[{{ $index }}][speaker_id]" onchange="selectMasterSpeaker(this)" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm">
                                    <option value="">-- Input Baru / Manual --</option>
                                    @foreach($speakers as $spk)
                                        <option value="{{ $spk->id }}" {{ $speaker->speaker_id == $spk->id ? 'selected' : '' }} data-name="{{ $spk->name }}" data-bio="{{ $spk->bio }}" data-instagram="{{ $spk->social_media['instagram'] ?? '' }}" data-linkedin="{{ $spk->social_media['linkedin'] ?? '' }}">{{ $spk->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Narasumber <span class="text-red-500">*</span></label>
                                    <input type="text" name="speakers[{{ $index }}][name]" value="{{ $speaker->name }}" {{ $readOnlyAttr }} required class="speaker-name w-full px-3 py-2 border border-slate-300 rounded-md text-sm {{ $inputBgClass }}">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Foto (Opsional)</label>
                                    <input type="file" name="speakers[{{ $index }}][photo]" accept="image/*" {{ $disabledAttr }} class="speaker-photo w-full px-2 py-1.5 border border-slate-300 rounded-md text-xs">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="block text-xs font-bold text-slate-700 mb-1">Biografi</label>
                                <textarea name="speakers[{{ $index }}][bio]" rows="2" {{ $readOnlyAttr }} class="speaker-bio w-full px-3 py-2 border border-slate-300 rounded-md text-sm {{ $inputBgClass }}">{{ $speaker->bio }}</textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-slate-50 p-3 rounded-lg border border-slate-100">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Instagram</label>
                                    <input type="text" name="speakers[{{ $index }}][social][instagram]" value="{{ $speaker->social_media['instagram'] ?? '' }}" {{ $readOnlyAttr }} class="speaker-instagram w-full px-3 py-2 border border-slate-300 rounded-md text-sm {{ $inputBgClass }}">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">LinkedIn</label>
                                    <input type="url" name="speakers[{{ $index }}][social][linkedin]" value="{{ $speaker->social_media['linkedin'] ?? '' }}" {{ $readOnlyAttr }} class="speaker-linkedin w-full px-3 py-2 border border-slate-300 rounded-md text-sm {{ $inputBgClass }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="bg-slate-50 px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                <h2 class="text-lg font-bold text-slate-900">4. Konten Tambahan</h2>
                <button type="button" onclick="addContent()" class="text-sm font-bold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200 hover:bg-emerald-100">
                    + Tambah Konten
                </button>
            </div>
            <div class="p-6">
                <div id="content-container" class="space-y-4">
                    @if($courseClass->additional_content)
                        @foreach($courseClass->additional_content as $idx => $content)
                            <div class="p-4 border border-emerald-100 rounded-xl bg-emerald-50/30 relative flex flex-col md:flex-row gap-4 items-start">
                                <div class="w-full md:w-1/4">
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Konten</label>
                                    <select name="additional_content[{{ $idx }}][type]" required class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm">
                                        <option value="text" {{ $content['type'] == 'text' ? 'selected' : '' }}>Teks / Pengumuman</option>
                                        <option value="link" {{ $content['type'] == 'link' ? 'selected' : '' }}>Tautan Luar</option>
                                        <option value="video" {{ $content['type'] == 'video' ? 'selected' : '' }}>Embed Video</option>
                                    </select>
                                </div>
                                <div class="w-full md:w-1/4">
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul</label>
                                    <input type="text" name="additional_content[{{ $idx }}][title]" value="{{ $content['title'] }}" required class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm">
                                </div>
                                <div class="w-full md:w-2/4">
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Isi Konten / URL</label>
                                    <div class="flex gap-2">
                                        <input type="text" name="additional_content[{{ $idx }}][content]" value="{{ $content['content'] }}" required class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm">
                                        <button type="button" onclick="this.parentElement.parentElement.parentElement.remove()" class="bg-red-100 text-red-600 px-3 py-2 rounded-md hover:bg-red-200">X</button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-4">
            <a href="{{ route('adminprogram.classes.index') }}" class="px-6 py-3 border border-slate-300 text-slate-700 font-bold rounded-xl mr-4 hover:bg-slate-50">Batal</a>
            <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script>
    // JS akan meneruskan index sesuai jumlah data yang sudah ada dari database
    let speakerIndex = {{ $courseClass->speakers->count() }};
    let contentIndex = {{ is_array($courseClass->additional_content) ? count($courseClass->additional_content) : 0 }};

    function addSpeaker() {
        const container = document.getElementById('speaker-container');
        const html = `
            <div class="speaker-block p-5 border border-slate-200 rounded-xl bg-white relative shadow-sm group">
                <button type="button" onclick="this.parentElement.remove()" class="absolute top-3 right-3 text-red-500 hover:bg-red-50 p-1.5 rounded-lg">X</button>
                
                <div class="mb-4 pr-8">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pilih dari Narasumber Terdaftar (Atau Input Baru)</label>
                    <select name="speakers[${speakerIndex}][speaker_id]" onchange="selectMasterSpeaker(this)" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm">
                        <option value="">-- Input Baru / Manual --</option>
                        @foreach($speakers as $spk)
                            <option value="{{ $spk->id }}" data-name="{{ $spk->name }}" data-bio="{{ $spk->bio }}" data-instagram="{{ $spk->social_media['instagram'] ?? '' }}" data-linkedin="{{ $spk->social_media['linkedin'] ?? '' }}">{{ $spk->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Narasumber <span class="text-red-500">*</span></label>
                        <input type="text" name="speakers[${speakerIndex}][name]" required class="speaker-name w-full px-3 py-2 border border-slate-300 rounded-md text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Foto Profil</label>
                        <input type="file" name="speakers[${speakerIndex}][photo]" accept="image/*" class="speaker-photo w-full px-2 py-1.5 border border-slate-300 rounded-md text-xs">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Biografi</label>
                    <textarea name="speakers[${speakerIndex}][bio]" rows="2" class="speaker-bio w-full px-3 py-2 border border-slate-300 rounded-md text-sm"></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-slate-50 p-3 rounded-lg border border-slate-100">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Instagram</label>
                        <input type="text" name="speakers[${speakerIndex}][social][instagram]" class="speaker-instagram w-full px-3 py-2 border border-slate-300 rounded-md text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">LinkedIn</label>
                        <input type="url" name="speakers[${speakerIndex}][social][linkedin]" class="speaker-linkedin w-full px-3 py-2 border border-slate-300 rounded-md text-sm">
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

            nameInput.classList.add('bg-slate-100');
            bioInput.classList.add('bg-slate-100');
            igInput.classList.add('bg-slate-100');
            liInput.classList.add('bg-slate-100');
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

            nameInput.classList.remove('bg-slate-100');
            bioInput.classList.remove('bg-slate-100');
            igInput.classList.remove('bg-slate-100');
            liInput.classList.remove('bg-slate-100');
        }
    }

    function addContent() {
        const container = document.getElementById('content-container');
        const html = `
            <div class="p-4 border border-emerald-100 rounded-xl bg-emerald-50/30 relative flex flex-col md:flex-row gap-4 items-start">
                <div class="w-full md:w-1/4">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Konten</label>
                    <select name="additional_content[${contentIndex}][type]" required class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm">
                        <option value="text">Teks / Pengumuman</option>
                        <option value="link">Tautan Luar</option>
                        <option value="video">Embed Video</option>
                    </select>
                </div>
                <div class="w-full md:w-1/4">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Konten</label>
                    <input type="text" name="additional_content[${contentIndex}][title]" required class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm">
                </div>
                <div class="w-full md:w-2/4">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Isi Konten / URL</label>
                    <div class="flex gap-2">
                        <input type="text" name="additional_content[${contentIndex}][content]" required class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm">
                        <button type="button" onclick="this.parentElement.parentElement.parentElement.remove()" class="bg-red-100 text-red-600 px-3 py-2 rounded-md hover:bg-red-200">X</button>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        contentIndex++;
    }
</script>
@endsection
