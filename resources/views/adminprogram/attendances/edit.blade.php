@extends('adminprogram.layouts.app')
@section('title', 'Edit Sesi Presensi')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4">

    <div class="mb-6">
        <a href="{{ route('adminprogram.classes.attendances.index', $courseClass->id) }}" class="text-sm font-bold text-blue-600 hover:text-blue-800">&larr; Batal & Kembali</a>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-2">Edit Sesi Presensi</h1>
        <p class="text-sm text-slate-600 mt-1">Sesi: <strong>{{ $attendance->title }}</strong></p>
    </div>

    @if ($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 p-4 rounded-xl text-sm text-red-700">
            <ul class="list-disc list-inside">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('adminprogram.classes.attendances.update', [$courseClass->id, $attendance->id]) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-5">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Judul Sesi <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $attendance->title) }}" required class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Jadwal Dibuka <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="open_time" value="{{ old('open_time', \Carbon\Carbon::parse($attendance->open_time)->format('Y-m-d\TH:i')) }}" required class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Durasi Dibuka (Menit) <span class="text-red-500">*</span></label>
                    <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $attendance->duration_minutes) }}" required min="1" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
                </div>
            </div>

            <hr class="border-slate-100">

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Metode Kehadiran <span class="text-red-500">*</span></label>
                <select name="type" id="attendance_type" required class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-blue-500">
                    <option value="click" {{ $attendance->type === 'click' ? 'selected' : '' }}>Klik Langsung (Peserta hanya tekan tombol Hadir)</option>
                    <option value="token" {{ $attendance->type === 'token' ? 'selected' : '' }}>Gunakan Token / PIN Rahasia</option>
                    <option value="form" {{ $attendance->type === 'form' ? 'selected' : '' }}>Isi Formulir (Kumpulkan data/feedback)</option>
                </select>
            </div>

            <div id="box-token" class="{{ $attendance->type === 'token' ? '' : 'hidden' }} bg-purple-50 p-4 rounded-lg border border-purple-200">
                <label class="block text-sm font-bold text-purple-900 mb-1">Masukkan Token / PIN</label>
                <input type="text" name="token_code" id="input_token" value="{{ old('token_code', $attendance->token_code) }}" placeholder="Contoh: YOTA2026" class="w-full px-4 py-2 border border-purple-300 rounded-md text-sm font-mono uppercase">
                <p class="text-xs text-purple-600 mt-1 mb-3">Ubah jika Anda ingin mereset token presensi kelas ini.</p>

                <!-- Checkbox Formulir Tambahan -->
                <div class="flex items-center">
                    <input type="checkbox" name="token_include_form" id="token_include_form" value="1" {{ ($attendance->type === 'token' && is_array($attendance->form_schema) && count($attendance->form_schema) > 0) ? 'checked' : '' }} class="w-4 h-4 text-purple-600 border-purple-300 rounded focus:ring-purple-500">
                    <label for="token_include_form" class="ml-2 text-xs font-bold text-purple-900">Sertakan Formulir Isian Tambahan (Peserta wajib mengisi pertanyaan)</label>
                </div>
            </div>

            <div id="box-form" class="{{ ($attendance->type === 'form' || ($attendance->type === 'token' && is_array($attendance->form_schema) && count($attendance->form_schema) > 0)) ? '' : 'hidden' }} bg-amber-50 p-4 rounded-lg border border-amber-200">
                <div class="flex justify-between items-center mb-3">
                    <label class="block text-sm font-bold text-amber-900">Susun Pertanyaan Formulir</label>
                    <button type="button" onclick="addQuestion()" class="text-xs font-bold bg-amber-200 text-amber-800 px-2 py-1 rounded hover:bg-amber-300 transition">+ Tambah Pertanyaan</button>
                </div>
                <div id="form-questions" class="space-y-3">
                    @if(in_array($attendance->type, ['form', 'token']) && is_array($attendance->form_schema))
                        @foreach($attendance->form_schema as $index => $q)
                            <div class="bg-white p-3 border border-amber-200 rounded-md shadow-sm relative">
                                <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold text-xs hover:underline">Hapus</button>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-2 pr-8">
                                    <div>
                                        <label class="text-xs font-bold text-slate-700">Pertanyaan</label>
                                        <input type="text" name="form_schema[{{ $index }}][question]" value="{{ $q['question'] }}" required class="w-full px-2 py-1 border border-slate-300 rounded text-xs">
                                    </div>
                                    <div>
                                        <label class="text-xs font-bold text-slate-700">Tipe Jawaban</label>
                                        <select name="form_schema[{{ $index }}][type]" class="w-full px-2 py-1 border border-slate-300 rounded text-xs">
                                            <option value="text" {{ $q['type'] === 'text' ? 'selected' : '' }}>Teks Pendek</option>
                                            <option value="textarea" {{ $q['type'] === 'textarea' ? 'selected' : '' }}>Teks Panjang (Paragraf)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg hover:bg-blue-700 transition">Simpan Perubahan Presensi</button>
        </div>
    </form>
</div>

<script>
    const typeSelect = document.getElementById('attendance_type');
    const boxToken = document.getElementById('box-token');
    const inputToken = document.getElementById('input_token');
    const boxForm = document.getElementById('box-form');
    const includeFormCheckbox = document.getElementById('token_include_form');

    // Mulai dari jumlah form schema yang sudah ada, atau 0
    let qIndex = {{ is_array($attendance->form_schema) ? count($attendance->form_schema) : 0 }};

    function updateVisibility() {
        boxToken.classList.add('hidden');
        boxForm.classList.add('hidden');
        inputToken.required = false;

        const type = typeSelect.value;

        if (type === 'token') {
            boxToken.classList.remove('hidden');
            inputToken.required = true;
            if (includeFormCheckbox.checked) {
                boxForm.classList.remove('hidden');
                if (qIndex === 0) addQuestion();
            }
        } else if (type === 'form') {
            boxForm.classList.remove('hidden');
            if (qIndex === 0) addQuestion();
        }
    }

    typeSelect.addEventListener('change', updateVisibility);
    includeFormCheckbox.addEventListener('change', updateVisibility);

    // Validasi token required saat load pertama kali jika tipenya token
    if (typeSelect.value === 'token') {
        inputToken.required = true;
    }

    function addQuestion() {
        const container = document.getElementById('form-questions');
        const html = `
            <div class="bg-white p-3 border border-amber-200 rounded-md shadow-sm relative animate-fade-in">
                <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold text-xs hover:underline">Hapus</button>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-2 pr-8">
                    <div>
                        <label class="text-xs font-bold text-slate-700">Pertanyaan</label>
                        <input type="text" name="form_schema[${qIndex}][question]" required placeholder="Cth: Apa yang dipelajari hari ini?" class="w-full px-2 py-1 border border-slate-300 rounded text-xs">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-700">Tipe Jawaban</label>
                        <select name="form_schema[${qIndex}][type]" class="w-full px-2 py-1 border border-slate-300 rounded text-xs">
                            <option value="text">Teks Pendek</option>
                            <option value="textarea">Teks Panjang (Paragraf)</option>
                        </select>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        qIndex++;
    }
</script>
@endsection
