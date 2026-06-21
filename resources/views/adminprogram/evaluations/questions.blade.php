@extends('adminprogram.layouts.app')

@section('title', 'Kelola Pertanyaan Evaluasi')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center gap-2">
        <a href="{{ route('adminprogram.evaluations.index') }}" class="text-xs font-black text-emerald-600 dark:text-emerald-400 hover:underline uppercase tracking-wider">&larr; Kembali ke List</a>
    </div>

    <!-- Title -->
    <div>
        <h1 class="text-2xl font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight">Kelola Pertanyaan: {{ $evaluation->title }}</h1>
        <p class="text-xs text-zinc-500 dark:text-zinc-400 font-medium">Tambahkan pertanyaan fleksibel mirip Google Forms seperti Skala Rating, Pilihan Ganda, Kotak Centang, atau Jawaban Bebas.</p>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-900/50 rounded-2xl flex items-center gap-3">
            <span class="text-emerald-600 dark:text-emerald-400 text-lg">✅</span>
            <p class="text-xs font-extrabold text-emerald-800 dark:text-emerald-300">{{ session('success') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900/50 rounded-2xl">
            <div class="flex items-center gap-3 mb-2">
                <span class="text-rose-600 text-lg">⚠️</span>
                <p class="text-xs font-extrabold text-rose-800 dark:text-rose-455">Terjadi kesalahan input:</p>
            </div>
            <ul class="list-disc list-inside text-xs text-rose-700 dark:text-rose-400 pl-6 space-y-1 font-semibold">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- FORM BUILDER (Left Column) -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm p-6 space-y-4">
                <h3 class="text-xs font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-wider border-b border-zinc-100 dark:border-zinc-800/60 pb-2">Tambah Pertanyaan Baru</h3>
                
                <form action="{{ route('adminprogram.evaluations.questions.store', $evaluation->id) }}" method="POST" id="questionForm" class="space-y-5">
                    @csrf

                    <!-- Question Text -->
                    <div class="space-y-1.5">
                        <label for="question_text" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Teks Pertanyaan</label>
                        <textarea name="question_text" id="question_text" required rows="2" placeholder="Ketik pertanyaan di sini..."
                                  class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-850 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all"></textarea>
                    </div>

                    <!-- Question Type Selector -->
                    <div class="space-y-1.5">
                        <label for="question_type" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Tipe Pertanyaan</label>
                        <select name="question_type" id="question_type" onchange="toggleTypeConfig()" required
                                class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-850 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all">
                            <option value="scale">Linear Scale / Skala Rating (e.g. 1 - 5)</option>
                            <option value="text">Jawaban Bebas / Teks Masukan</option>
                            <option value="single_choice">Pilihan Ganda (Hanya pilih satu)</option>
                            <option value="multiple_choice">Kotak Centang (Bisa pilih banyak)</option>
                        </select>
                    </div>

                    <!-- Required Toggle -->
                    <div class="flex items-center gap-2.5">
                        <input type="checkbox" name="is_required" id="is_required" value="1" checked
                               class="w-4 h-4 text-emerald-600 border-zinc-300 rounded focus:ring-emerald-500">
                        <label for="is_required" class="text-xs font-black uppercase tracking-wider text-zinc-700 dark:text-zinc-350">Wajib Diisi oleh Peserta</label>
                    </div>

                    <!-- CONFIG: Linear Scale (Scale config options) -->
                    <div id="scale_config" class="space-y-4 p-4 bg-zinc-55 bg-zinc-50/50 dark:bg-zinc-950/40 border border-zinc-150 dark:border-zinc-850 rounded-2xl">
                        <h4 class="text-[9px] font-black uppercase tracking-widest text-zinc-400">Konfigurasi Skala Rating</h4>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="scale_min" class="text-[9px] font-black uppercase tracking-wider text-zinc-400">Nilai Terendah</label>
                                <select name="scale_min" id="scale_min" class="w-full px-3 py-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl text-xs font-semibold">
                                    <option value="1">1</option>
                                    <option value="0">0</option>
                                </select>
                            </div>
                            <div class="space-y-1.5">
                                <label for="scale_max" class="text-[9px] font-black uppercase tracking-wider text-zinc-400">Nilai Tertinggi</label>
                                <select name="scale_max" id="scale_max" class="w-full px-3 py-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl text-xs font-semibold">
                                    <option value="5" selected>5</option>
                                    <option value="10">10</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <div class="space-y-1">
                                <label for="scale_min_label" class="text-[9px] font-black uppercase tracking-wider text-zinc-405">Label Nilai Terendah (e.g. Buruk)</label>
                                <input type="text" name="scale_min_label" id="scale_min_label" placeholder="Sangat Kurang" value="Sangat Kurang"
                                       class="w-full px-3 py-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl text-xs font-semibold">
                            </div>
                            <div class="space-y-1">
                                <label for="scale_max_label" class="text-[9px] font-black uppercase tracking-wider text-zinc-405">Label Nilai Tertinggi (e.g. Sangat Baik)</label>
                                <input type="text" name="scale_max_label" id="scale_max_label" placeholder="Sangat Baik" value="Sangat Baik"
                                       class="w-full px-3 py-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl text-xs font-semibold">
                            </div>
                        </div>
                    </div>

                    <!-- CONFIG: Choices (Single / Multiple Choice configuration) -->
                    <div id="choices_config" class="hidden space-y-4 p-4 bg-zinc-50/50 dark:bg-zinc-950/40 border border-zinc-150 dark:border-zinc-850 rounded-2xl">
                        <div class="flex justify-between items-center border-b border-zinc-100 dark:border-zinc-800 pb-1.5">
                            <h4 class="text-[9px] font-black uppercase tracking-widest text-zinc-400">Pilihan Jawaban</h4>
                            <button type="button" onclick="addChoiceField()"
                                    class="text-[9px] font-black uppercase text-emerald-600 dark:text-emerald-450 hover:underline">
                                ➕ Tambah Opsi
                            </button>
                        </div>
                        
                        <div id="choices_container" class="space-y-2">
                            <!-- Dynamic inputs will be placed here -->
                            <div class="flex items-center gap-2 choice-row">
                                <input type="text" name="choices[]" placeholder="Opsi 1" required
                                       class="flex-1 px-3 py-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl text-xs font-semibold">
                                <button type="button" onclick="removeChoiceField(this)" class="text-zinc-400 hover:text-rose-600 text-sm">❌</button>
                            </div>
                            <div class="flex items-center gap-2 choice-row">
                                <input type="text" name="choices[]" placeholder="Opsi 2" required
                                       class="flex-1 px-3 py-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl text-xs font-semibold">
                                <button type="button" onclick="removeChoiceField(this)" class="text-zinc-400 hover:text-rose-600 text-sm">❌</button>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                        Tambahkan Pertanyaan
                    </button>
                </form>
            </div>
        </div>

        <!-- LIST & PREVIEW (Right Column) -->
        <div class="lg:col-span-7 space-y-4">
            <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm p-6 space-y-4">
                <h3 class="text-xs font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-wider border-b border-zinc-100 dark:border-zinc-800/60 pb-2">Daftar Pertanyaan Saat Ini</h3>
                
                @if($evaluation->questions->count() > 0)
                    <div class="space-y-4 divide-y divide-zinc-100 dark:divide-zinc-800/50">
                        @foreach($evaluation->questions as $index => $question)
                            <div class="pt-4 first:pt-0 group flex items-start justify-between gap-4">
                                <div class="space-y-2 flex-grow">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-black text-zinc-400">#{{ $index + 1 }}</span>
                                        @if($question->is_required)
                                            <span class="text-[9px] font-black uppercase bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 px-1.5 py-0.5 rounded">Wajib</span>
                                        @endif
                                        <span class="text-[9px] font-black uppercase bg-zinc-100 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 px-1.5 py-0.5 rounded">
                                            @if($question->question_type === 'scale') Skala rating
                                            @elseif($question->question_type === 'text') Masukan teks
                                            @elseif($question->question_type === 'single_choice') Pilihan ganda
                                            @elseif($question->question_type === 'multiple_choice') Kotak centang
                                            @endif
                                        </span>
                                    </div>
                                    
                                    <h4 class="font-extrabold text-zinc-850 dark:text-zinc-150 text-sm leading-snug">
                                        {{ $question->question_text }}
                                    </h4>

                                    <!-- Render Preview of Input based on Type -->
                                    <div class="p-3 bg-zinc-50/50 dark:bg-zinc-950/20 border border-zinc-100 dark:border-zinc-850 rounded-2xl max-w-lg">
                                        @if($question->question_type === 'scale')
                                            <!-- Linear Scale Preview -->
                                            <div class="space-y-1.5">
                                                <div class="flex justify-between text-[10px] text-zinc-400 font-extrabold px-1">
                                                    <span>{{ $question->options['min_label'] ?? 'Kurang' }} ({{ $question->options['min'] ?? 1 }})</span>
                                                    <span>{{ $question->options['max_label'] ?? 'Sangat Baik' }} ({{ $question->options['max'] ?? 5 }})</span>
                                                </div>
                                                <div class="flex items-center justify-between gap-2 bg-white dark:bg-zinc-900/60 p-2 rounded-xl border border-zinc-100 dark:border-zinc-800">
                                                    @for($i = ($question->options['min'] ?? 1); $i <= ($question->options['max'] ?? 5); $i++)
                                                        <label class="flex flex-col items-center gap-1 cursor-pointer">
                                                            <input type="radio" disabled class="text-emerald-600 focus:ring-emerald-500">
                                                            <span class="text-xs font-black text-zinc-500">{{ $i }}</span>
                                                        </label>
                                                    @endfor
                                                </div>
                                            </div>
                                        @elseif($question->question_type === 'text')
                                            <!-- Text Input Preview -->
                                            <textarea disabled placeholder="Tanggapan teks peserta..." 
                                                      class="w-full px-3 py-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl text-xs italic text-zinc-400"></textarea>
                                        @elseif($question->question_type === 'single_choice')
                                            <!-- Single Choice Preview -->
                                            <div class="space-y-1.5">
                                                @foreach(($question->options ?? []) as $opt)
                                                    <label class="flex items-center gap-2 text-xs font-bold text-zinc-600 dark:text-zinc-400">
                                                        <input type="radio" disabled class="text-emerald-600">
                                                        <span>{{ $opt }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @elseif($question->question_type === 'multiple_choice')
                                            <!-- Multiple Choice Preview -->
                                            <div class="space-y-1.5">
                                                @foreach(($question->options ?? []) as $opt)
                                                    <label class="flex items-center gap-2 text-xs font-bold text-zinc-600 dark:text-zinc-400">
                                                        <input type="checkbox" disabled class="text-emerald-600 rounded">
                                                        <span>{{ $opt }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Delete Question Form -->
                                <form action="{{ route('adminprogram.evaluations.questions.destroy', [$evaluation->id, $question->id]) }}" method="POST" onsubmit="return confirm('Hapus pertanyaan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-zinc-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/20 rounded-xl transition-all">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-16 text-center border-2 border-dashed border-zinc-200 dark:border-zinc-800 rounded-3xl">
                        <p class="text-zinc-400 dark:text-zinc-500 font-bold italic">Belum ada pertanyaan. Tambahkan pertanyaan pertama di form sebelah kiri.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    function toggleTypeConfig() {
        const type = document.getElementById('question_type').value;
        const scaleConfig = document.getElementById('scale_config');
        const choicesConfig = document.getElementById('choices_config');

        const scaleInputs = scaleConfig.querySelectorAll('input, select');
        const choiceInputs = choicesConfig.querySelectorAll('input');

        if (type === 'scale') {
            scaleConfig.classList.remove('hidden');
            choicesConfig.classList.add('hidden');
            
            scaleInputs.forEach(i => i.disabled = false);
            choiceInputs.forEach(i => {
                i.disabled = true;
                i.removeAttribute('required');
            });
        } else if (type === 'single_choice' || type === 'multiple_choice') {
            scaleConfig.classList.add('hidden');
            choicesConfig.classList.remove('hidden');
            
            scaleInputs.forEach(i => i.disabled = true);
            choiceInputs.forEach(i => {
                i.disabled = false;
                i.setAttribute('required', 'required');
            });
        } else {
            scaleConfig.classList.add('hidden');
            choicesConfig.classList.add('hidden');
            
            scaleInputs.forEach(i => i.disabled = true);
            choiceInputs.forEach(i => {
                i.disabled = true;
                i.removeAttribute('required');
            });
        }
    }

    function addChoiceField() {
        const container = document.getElementById('choices_container');
        const count = container.children.length + 1;
        const type = document.getElementById('question_type').value;
        const isDisabled = !(type === 'single_choice' || type === 'multiple_choice');
        
        const row = document.createElement('div');
        row.className = 'flex items-center gap-2 choice-row';
        row.innerHTML = `
            <input type="text" name="choices[]" placeholder="Opsi ${count}" ${isDisabled ? 'disabled' : 'required'}
                   class="flex-1 px-3 py-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-xl text-xs font-semibold">
            <button type="button" onclick="removeChoiceField(this)" class="text-zinc-400 hover:text-rose-600 text-sm">❌</button>
        `;
        container.appendChild(row);
    }

    function removeChoiceField(button) {
        const container = document.getElementById('choices_container');
        if (container.children.length <= 1) {
            alert('Formulir pilihan ganda minimal harus memiliki 1 opsi jawaban!');
            return;
        }
        button.closest('.choice-row').remove();

        // Update placeholder numbers
        const inputs = container.querySelectorAll('input');
        inputs.forEach((input, idx) => {
            input.placeholder = `Opsi ${idx + 1}`;
        });
    }

    document.addEventListener('DOMContentLoaded', toggleTypeConfig);
</script>
@endsection
