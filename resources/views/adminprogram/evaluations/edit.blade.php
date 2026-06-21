@extends('adminprogram.layouts.app')

@section('title', 'Edit Evaluasi')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center gap-2">
        <a href="{{ route('adminprogram.evaluations.index') }}" class="text-xs font-black text-emerald-600 dark:text-emerald-400 hover:underline uppercase tracking-wider">&larr; Kembali ke List</a>
    </div>

    <!-- Title -->
    <div>
        <h1 class="text-2xl font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight">Edit Formulir Evaluasi</h1>
        <p class="text-xs text-zinc-500 dark:text-zinc-400 font-medium">Ubah judul, keterangan, target, atau sifat wajib dari formulir evaluasi ini.</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm p-6 md:p-8">
        <form action="{{ route('adminprogram.evaluations.update', $evaluation->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Title Input -->
            <div class="space-y-1.5">
                <label for="title" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Judul Evaluasi</label>
                <input type="text" name="title" id="title" required value="{{ old('title', $evaluation->title) }}" placeholder="Contoh: Evaluasi Kepuasan Pembelajaran Kelas React"
                       class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-850 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all">
                @error('title')
                    <span class="text-[10px] font-bold text-rose-600">{{ $message }}</span>
                @enderror
            </div>

            <!-- Description Input -->
            <div class="space-y-1.5">
                <label for="description" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Deskripsi / Petunjuk Pengisian (Opsional)</label>
                <textarea name="description" id="description" rows="3" placeholder="Berikan deskripsi singkat atau instruksi pengisian..."
                          class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-850 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all">{{ old('description', $evaluation->description) }}</textarea>
                @error('description')
                    <span class="text-[10px] font-bold text-rose-600">{{ $message }}</span>
                @enderror
            </div>

            <!-- Target Type Selector -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-1.5">
                    <label for="target_type" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Tautkan Evaluasi Ke</label>
                    <select name="target_type" id="target_type" onchange="toggleTargetFields()" required
                            class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-850 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all">
                        <option value="program" {{ $evaluation->target_type === 'program' ? 'selected' : '' }}>1 Program Pembelajaran</option>
                        <option value="class" {{ $evaluation->target_type === 'class' ? 'selected' : '' }}>Per-Kelas Spesifik</option>
                    </select>
                </div>

                <!-- Target ID (Program) -->
                <div class="space-y-1.5" id="program_wrapper">
                    <label for="target_id_program" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Pilih Program</label>
                    <select id="target_id_program" class="target_selector w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-850 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all">
                        @foreach($programs as $p)
                            <option value="{{ $p['id'] }}" {{ ($evaluation->target_type === 'program' && $evaluation->target_id == $p['id']) ? 'selected' : '' }}>{{ $p['name'] ?? $p['program_name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Target ID (Class) -->
                <div class="space-y-1.5 hidden" id="class_wrapper">
                    <label for="target_id_class" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Pilih Kelas</label>
                    <select id="target_id_class" class="target_selector w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-850 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all">
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ ($evaluation->target_type === 'class' && $evaluation->target_id == $c->id) ? 'selected' : '' }}>[{{ $c->execution_date->format('d M Y') }}] {{ $c->title }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Hidden Input to carry actual target_id -->
                <input type="hidden" name="target_id" id="actual_target_id">
            </div>

            <!-- Mandatory Setting -->
            <div class="flex items-center gap-3 p-4 bg-zinc-50 dark:bg-zinc-950/40 border border-zinc-150 dark:border-zinc-850 rounded-2xl">
                <input type="checkbox" name="is_mandatory" id="is_mandatory" value="1" {{ $evaluation->is_mandatory ? 'checked' : '' }}
                       class="w-4 h-4 text-emerald-600 border-zinc-300 rounded focus:ring-emerald-500">
                <div>
                    <label for="is_mandatory" class="text-xs font-black uppercase tracking-wider text-zinc-800 dark:text-zinc-200 block">Sifatnya Wajib (Mandatory)</label>
                    <span class="text-[10px] text-zinc-400 font-medium">Jika dicentang, peserta wajib mengisi formulir ini sebelum dapat melanjutkan aktivitas.</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('adminprogram.evaluations.index') }}" 
                   class="px-5 py-3 bg-zinc-150 hover:bg-zinc-200 dark:bg-zinc-805 dark:hover:bg-zinc-800 text-zinc-700 dark:text-zinc-300 text-xs font-black uppercase tracking-wider rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit" onclick="prepareSubmit()"
                        class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleTargetFields() {
        const type = document.getElementById('target_type').value;
        const progWrap = document.getElementById('program_wrapper');
        const classWrap = document.getElementById('class_wrapper');

        if (type === 'program') {
            progWrap.classList.remove('hidden');
            classWrap.classList.add('hidden');
        } else {
            progWrap.classList.add('hidden');
            classWrap.classList.remove('hidden');
        }
    }

    function prepareSubmit() {
        const type = document.getElementById('target_type').value;
        const actualTargetInput = document.getElementById('actual_target_id');

        if (type === 'program') {
            actualTargetInput.value = document.getElementById('target_id_program').value;
        } else {
            actualTargetInput.value = document.getElementById('target_id_class').value;
        }
    }

    // Run once on load to initialize correct values
    document.addEventListener('DOMContentLoaded', function() {
        toggleTargetFields();
        prepareSubmit();
    });
</script>
@endsection
