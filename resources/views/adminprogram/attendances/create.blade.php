@extends('adminprogram.layouts.app')
@section('title', 'Buat Sesi Presensi')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4">

    <div class="mb-6">
        <a href="{{ route('adminprogram.classes.attendances.index', $courseClass->id) }}" class="text-sm font-bold text-blue-600 hover:text-blue-800">&larr; Batal & Kembali</a>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-2">Buat Sesi Presensi Baru</h1>
    </div>

    @if ($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 p-4 rounded-xl text-sm text-red-700">
            <ul class="list-disc list-inside">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('adminprogram.classes.attendances.store', $courseClass->id) }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-5">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Judul Sesi <span class="text-red-500">*</span></label>
                <input type="text" name="title" required placeholder="Contoh: Presensi Pertemuan 1 - Pagi" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Jadwal Dibuka <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="open_time" required class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Durasi Dibuka (Menit) <span class="text-red-500">*</span></label>
                    <input type="number" name="duration_minutes" required value="30" min="1" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
                    <p class="text-[10px] text-slate-500 mt-1">Sistem akan otomatis menutup presensi setelah durasi ini habis.</p>
                </div>
            </div>

            <hr class="border-slate-100">

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Metode Kehadiran <span class="text-red-500">*</span></label>
                <select name="type" id="attendance_type" required class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-blue-500">
                    <option value="click">Klik Langsung (Peserta hanya tekan tombol Hadir)</option>
                    <option value="token">Gunakan Token / PIN Rahasia</option>
                    <option value="form">Isi Formulir (Kumpulkan data/feedback)</option>
                </select>
            </div>

            <div id="box-token" class="hidden bg-purple-50 p-4 rounded-lg border border-purple-200">
                <label class="block text-sm font-bold text-purple-900 mb-1">Masukkan Token / PIN</label>
                <input type="text" name="token_code" id="input_token" placeholder="Contoh: YOTA2026" class="w-full px-4 py-2 border border-purple-300 rounded-md text-sm font-mono uppercase">
                <p class="text-xs text-purple-600 mt-1 mb-3">Berikan token ini kepada peserta saat kelas berlangsung.</p>

                <!-- Checkbox Formulir Tambahan -->
                <div class="flex items-center">
                    <input type="checkbox" name="token_include_form" id="token_include_form" value="1" class="w-4 h-4 text-purple-600 border-purple-300 rounded focus:ring-purple-500">
                    <label for="token_include_form" class="ml-2 text-xs font-bold text-purple-900">Sertakan Formulir Isian Tambahan (Peserta wajib mengisi pertanyaan)</label>
                </div>
            </div>

            <div id="box-form" class="hidden bg-amber-50 p-4 rounded-lg border border-amber-200">
                <div class="flex justify-between items-center mb-3">
                    <label class="block text-sm font-bold text-amber-900">Susun Pertanyaan Formulir</label>
                    <button type="button" onclick="addQuestion()" class="text-xs font-bold bg-amber-200 text-amber-800 px-2 py-1 rounded hover:bg-amber-300">+ Tambah Pertanyaan</button>
                </div>
                <div id="form-questions" class="space-y-3">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3 bg-slate-900 text-white font-bold rounded-xl shadow-lg hover:bg-slate-800 transition">Buat Sesi Presensi</button>
        </div>
    </form>
</div>

<script>
    const typeSelect = document.getElementById('attendance_type');
    const boxToken = document.getElementById('box-token');
    const inputToken = document.getElementById('input_token');
    const boxForm = document.getElementById('box-form');
    const includeFormCheckbox = document.getElementById('token_include_form');
    let qIndex = 0;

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

    function addQuestion() {
        const container = document.getElementById('form-questions');
        const html = `
            <div class="bg-white p-3 border border-amber-200 rounded-md shadow-sm relative">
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
