@extends('adminprogram.layouts.app')
@section('title', 'Buat Tugas Baru')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">

    <div class="mb-6">
        <a href="{{ route('adminprogram.classes.assignments.index', $courseClass->id) }}" class="text-sm font-bold text-blue-600 hover:text-blue-800">&larr; Batal & Kembali</a>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-2">Terbitkan Tugas Baru</h1>
        <p class="text-sm text-slate-600 mt-1">Kelas: <strong>{{ $courseClass->title }}</strong></p>
    </div>

    @if ($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 p-4 rounded-xl text-sm text-red-700">
            <ul class="list-disc list-inside">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('adminprogram.classes.assignments.store', $courseClass->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-5">
            <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-2">1. Detail & Instruksi</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Judul Tugas <span class="text-red-500">*</span></label>
                    <input type="text" name="title" required placeholder="Contoh: Makalah Observasi Lingkungan" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Tenggat Waktu (Due Date) <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="due_date" required class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Instruksi Lengkap <span class="text-red-500">*</span></label>
                <textarea name="description" rows="5" required placeholder="Tuliskan petunjuk pengerjaan tugas secara detail di sini..." class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-blue-500"></textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Lampiran File Soal (Opsional)</label>
                <input type="file" name="attachment" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-[10px] text-slate-500 mt-1">Maksimal 5MB. Berguna jika Anda memiliki file PDF/Word yang harus dibaca peserta.</p>
            </div>
        </div>

        <div class="bg-amber-50 p-6 rounded-2xl border border-amber-200">
            <h2 class="text-lg font-bold text-amber-900 mb-1">2. Format Pengumpulan Tugas</h2>
            <p class="text-sm text-amber-700 mb-4">Tentukan apa saja yang WAJIB dikumpulkan oleh peserta (Bisa file, link, atau teks).</p>

            <div id="schema-container" class="space-y-4 mb-4">
                </div>

            <div class="flex flex-wrap gap-2 bg-white p-3 rounded-lg border border-amber-200 justify-center">
                <span class="text-xs font-bold text-slate-400 w-full text-center mb-1">Tambah Kolom Pengumpulan:</span>
                <button type="button" onclick="addSchema('file')" class="px-3 py-1.5 bg-blue-50 text-blue-700 text-xs font-bold rounded-lg border border-blue-200 hover:bg-blue-100 transition">+ Minta File (PDF/IMG)</button>
                <button type="button" onclick="addSchema('link')" class="px-3 py-1.5 bg-purple-50 text-purple-700 text-xs font-bold rounded-lg border border-purple-200 hover:bg-purple-100 transition">+ Minta Tautan (Link)</button>
                <button type="button" onclick="addSchema('text')" class="px-3 py-1.5 bg-slate-100 text-slate-700 text-xs font-bold rounded-lg border border-slate-200 hover:bg-slate-200 transition">+ Minta Teks Catatan</button>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3 bg-slate-900 text-white font-bold rounded-xl shadow-lg hover:bg-slate-800 transition">Terbitkan Tugas Sekarang</button>
        </div>
    </form>
</div>

<script>
    let schemaIndex = 0;

    function addSchema(type) {
        const container = document.getElementById('schema-container');
        let icon = '';
        let typeName = '';
        let placeholder = '';

        if (type === 'file') {
            icon = '📄'; typeName = 'Upload File'; placeholder = 'Cth: Upload Laporan Praktikum (PDF)';
        } else if (type === 'link') {
            icon = '🔗'; typeName = 'Tautan / Link'; placeholder = 'Cth: Masukkan Link Repositori GitHub';
        } else if (type === 'text') {
            icon = '📝'; typeName = 'Teks Pendek'; placeholder = 'Cth: Tuliskan kesimpulan singkat Anda';
        }

        const html = `
            <div class="bg-white p-4 border border-amber-200 rounded-xl shadow-sm relative animate-fade-in group">
                <input type="hidden" name="schema[${schemaIndex}][type]" value="${type}">

                <button type="button" onclick="this.parentElement.remove()" class="absolute top-3 right-3 text-red-400 hover:text-red-600 font-bold text-xs p-1">Hapus</button>

                <div class="flex items-center gap-2 mb-3">
                    <span class="text-lg">${icon}</span>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-700 bg-amber-100 px-2 py-0.5 rounded">${typeName}</span>
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kolom <span class="text-red-500">*</span></label>
                        <input type="text" name="schema[${schemaIndex}][label]" required placeholder="${placeholder}" class="w-full px-3 py-2 border border-slate-300 rounded-md text-sm focus:ring-amber-500">
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="schema[${schemaIndex}][is_required]" id="req_${schemaIndex}" value="1" checked class="w-4 h-4 text-amber-600 border-slate-300 rounded focus:ring-amber-500">
                        <label for="req_${schemaIndex}" class="ml-2 text-xs font-bold text-slate-700">Wajib Diisi oleh Peserta</label>
                    </div>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', html);
        schemaIndex++;
    }

    // Tampilkan 1 permintaan upload file secara default
    document.addEventListener('DOMContentLoaded', () => {
        addSchema('file');
    });
</script>
@endsection
