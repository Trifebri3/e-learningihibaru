@extends('adminprogram.layouts.app')
@section('title', 'Buat Modul Ujian Baru')

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4">

    <div class="mb-6">
        <a href="{{ route('adminprogram.classes.quizzes.index', $courseClass->id) }}" class="text-sm font-bold text-blue-600 hover:text-blue-800">&larr; Batal & Kembali</a>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-2">Buat Modul Ujian / Kuis</h1>
        <p class="text-sm text-slate-600 mt-1">Kelas: <strong>{{ $courseClass->title }}</strong></p>
    </div>

    @if ($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 p-4 rounded-xl text-sm text-red-700">
            <ul class="list-disc list-inside">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('adminprogram.classes.quizzes.store', $courseClass->id) }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-5">
            <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-2">1. Pengaturan Ujian</h2>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Judul Ujian/Kuis <span class="text-red-500">*</span></label>
                <input type="text" name="title" required placeholder="Contoh: Pre-Test Modul 1, Ujian Akhir Semester..." class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Waktu Mulai Akses <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="start_time" required class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Waktu Tutup (Deadline) <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="end_time" required class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Durasi Pengerjaan (Menit) <span class="text-red-500">*</span></label>
                    <input type="number" name="duration_minutes" required placeholder="Cth: 60" min="1" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
                    <p class="text-[10px] text-slate-500 mt-1">Timer mundur bagi peserta sejak soal dibuka.</p>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Batas Percobaan Ujian <span class="text-red-500">*</span></label>
                    <input type="number" name="max_attempts" required value="1" min="0" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
                    <p class="text-[10px] text-slate-500 mt-1">Isi "1" untuk sekali saja, atau "0" jika boleh dikerjakan berulang kali (unlimited).</p>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Passing Grade (Nilai Kelulusan)</label>
                    <input type="number" name="passing_grade" placeholder="Cth: 75" min="0" max="100" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
                    <p class="text-[10px] text-slate-500 mt-1">Kosongkan jika tidak ada batas KKM.</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Instruksi Tambahan (Opsional)</label>
                <textarea name="description" rows="3" placeholder="Tuliskan pesan pembuka / aturan main ujian ini..." class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm"></textarea>
            </div>
        </div>

        <div class="bg-purple-50 p-6 rounded-2xl border border-purple-200">
            <div class="flex justify-between items-center mb-1">
                <h2 class="text-lg font-bold text-purple-900">2. Bank Soal (Builder)</h2>
                <div class="text-sm font-bold bg-white px-3 py-1 rounded shadow-sm border border-slate-200">
                    Total Bobot: <span id="total-weight-display" class="text-red-600">0</span> / 100
                </div>
            </div>
            <p class="text-sm text-purple-700 mb-4">Tambahkan pertanyaan untuk ujian ini. <b>Pastikan total akumulasi "Bobot Nilai" dari semua soal berjumlah 100</b> agar persentase penilaian akurat.</p>

            <div id="questions-container" class="space-y-4 mb-4">
                </div>

            <div class="flex flex-wrap gap-2 bg-white p-3 rounded-lg border border-purple-200 justify-center">
                <span class="text-xs font-bold text-slate-400 w-full text-center mb-1">Tambah Bentuk Soal:</span>
                <button type="button" onclick="addQuestion('multiple_choice')" class="px-4 py-2 bg-blue-50 text-blue-700 text-xs font-bold rounded-lg border border-blue-200 hover:bg-blue-100 transition">+ Pilihan Ganda (Auto-Grade)</button>
                <button type="button" onclick="addQuestion('essay')" class="px-4 py-2 bg-amber-50 text-amber-700 text-xs font-bold rounded-lg border border-amber-200 hover:bg-amber-100 transition">+ Esai / Uraian (Manual Grade)</button>
            </div>
        </div>

        <div class="flex justify-end pb-12">
            <button type="submit" class="px-8 py-3 bg-slate-900 text-white font-bold rounded-xl shadow-lg hover:bg-slate-800 transition">Terbitkan Ujian</button>
        </div>
    </form>
</div>

<script>
    let qIndex = 0;

    function updateTotalWeight() {
        let total = 0;
        document.querySelectorAll('.question-weight').forEach(input => {
            let val = parseFloat(input.value);
            if (!isNaN(val)) total += val;
        });
        const display = document.getElementById('total-weight-display');
        display.innerText = total;
        if (total === 100) {
            display.classList.remove('text-red-600');
            display.classList.add('text-emerald-600');
        } else {
            display.classList.remove('text-emerald-600');
            display.classList.add('text-red-600');
        }
    }

    function addQuestion(type) {
        const container = document.getElementById('questions-container');
        let html = '';

        if (type === 'multiple_choice') {
            html = `
            <div class="bg-white p-4 border border-blue-200 rounded-xl shadow-sm relative animate-fade-in group">
                <input type="hidden" name="questions[${qIndex}][type]" value="multiple_choice">
                <button type="button" onclick="this.parentElement.remove(); updateTotalWeight();" class="absolute top-3 right-3 text-red-400 hover:text-red-600 font-bold text-xs p-1 bg-red-50 rounded">X Hapus</button>

                <span class="text-xs font-bold uppercase tracking-wider text-blue-700 bg-blue-100 px-2 py-0.5 rounded mb-3 inline-block">Soal Pilihan Ganda</span>

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pertanyaan <span class="text-red-500">*</span></label>
                        <textarea name="questions[${qIndex}][question]" required rows="2" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-blue-500"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 pl-4 border-l-2 border-blue-100">
                        <div>
                            <label class="text-[10px] font-bold text-slate-500">Opsi A</label>
                            <input type="text" name="questions[${qIndex}][options][a]" required class="w-full px-2 py-1.5 border border-slate-300 rounded text-xs focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-500">Opsi B</label>
                            <input type="text" name="questions[${qIndex}][options][b]" required class="w-full px-2 py-1.5 border border-slate-300 rounded text-xs focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-500">Opsi C</label>
                            <input type="text" name="questions[${qIndex}][options][c]" required class="w-full px-2 py-1.5 border border-slate-300 rounded text-xs focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-500">Opsi D</label>
                            <input type="text" name="questions[${qIndex}][options][d]" required class="w-full px-2 py-1.5 border border-slate-300 rounded text-xs focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 bg-slate-50 p-2 rounded border border-slate-200 mt-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kunci Jawaban <span class="text-red-500">*</span></label>
                            <select name="questions[${qIndex}][correct_answer]" required class="w-full px-2 py-1 border border-slate-300 rounded text-xs font-bold bg-white focus:ring-blue-500">
                                <option value="a">A</option><option value="b">B</option><option value="c">C</option><option value="d">D</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Bobot Nilai <span class="text-red-500">*</span></label>
                            <input type="number" name="questions[${qIndex}][weight]" required placeholder="Cth: 10" oninput="updateTotalWeight()" class="w-full px-2 py-1 border border-slate-300 rounded text-xs question-weight focus:ring-blue-500">
                        </div>
                    </div>
                </div>
            </div>`;
        } else if (type === 'essay') {
            html = `
            <div class="bg-white p-4 border border-amber-200 rounded-xl shadow-sm relative animate-fade-in group">
                <input type="hidden" name="questions[${qIndex}][type]" value="essay">
                <button type="button" onclick="this.parentElement.remove(); updateTotalWeight();" class="absolute top-3 right-3 text-red-400 hover:text-red-600 font-bold text-xs p-1 bg-red-50 rounded">X Hapus</button>

                <span class="text-xs font-bold uppercase tracking-wider text-amber-700 bg-amber-100 px-2 py-0.5 rounded mb-3 inline-block">Soal Esai / Uraian</span>

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pertanyaan <span class="text-red-500">*</span></label>
                        <textarea name="questions[${qIndex}][question]" required rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-amber-500"></textarea>
                    </div>

                    <div class="bg-slate-50 p-2 rounded border border-slate-200 w-1/2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Bobot Nilai Maksimal <span class="text-red-500">*</span></label>
                        <input type="number" name="questions[${qIndex}][weight]" required placeholder="Cth: 30" oninput="updateTotalWeight()" class="w-full px-2 py-1 border border-slate-300 rounded text-xs question-weight focus:ring-amber-500">
                    </div>
                </div>
            </div>`;
        }

        container.insertAdjacentHTML('beforeend', html);
        qIndex++;
        updateTotalWeight();
    }
</script>
@endsection
