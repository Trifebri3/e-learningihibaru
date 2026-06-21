@extends('peserta.layouts.app')

@section('title', 'Mengerjakan Ujian: ' . $quiz->title)

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <div class="sticky top-4 z-40 bg-slate-900 text-white rounded-3xl p-6 shadow-xl border border-slate-800 mb-8 flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <h1 class="text-lg font-black tracking-tight mb-1">{{ $quiz->title }}</h1>
            <p class="text-xs text-purple-300 font-bold">
                Percobaan #{{ $attempt->attempt_number }} &bull; Durasi: {{ $quiz->duration_minutes }} Menit
            </p>
        </div>

        <div class="flex items-center gap-3 bg-white/10 px-5 py-3 rounded-2xl border border-white/10 backdrop-blur-sm">
            <span class="text-slate-300 text-xs font-black uppercase tracking-wider">⏱️ Sisa Waktu:</span>
            <span id="timer-display" class="font-mono text-xl md:text-2xl font-black text-amber-400">
                00:00:00
            </span>
        </div>
    </div>

    <form id="quiz-form"
          action="{{ route('participant.quizzes.submitAttempt', [$quiz->id, $attempt->id]) }}"
          method="POST"
          class="space-y-6">
        @csrf

        @foreach($quiz->questions_schema as $index => $q)
            <div class="bg-white rounded-3xl border border-slate-200 p-6 md:p-8 shadow-sm relative hover:border-purple-200 transition-colors">

                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <span class="text-xs bg-slate-100 text-slate-700 font-black px-3 py-1 rounded-full border border-slate-200">
                        SOAL {{ $index + 1 }}
                    </span>
                    <span class="text-xs text-purple-600 font-bold bg-purple-50 px-3 py-1 rounded-full border border-purple-100">
                        Bobot: {{ $q['weight'] }}%
                    </span>
                </div>

                <div class="text-sm md:text-base font-bold text-slate-800 mb-4 whitespace-pre-line leading-relaxed">
                    {{ $q['question'] }}
                </div>

                <div class="space-y-3">
                    @if($q['type'] === 'multiple_choice')
                        @foreach(['a', 'b', 'c', 'd'] as $opt)
                            @if(isset($q['options'][$opt]) && !empty($q['options'][$opt]))
                                <label class="flex items-center gap-3 p-4 rounded-xl border border-slate-200 hover:bg-slate-50 hover:border-slate-300 cursor-pointer transition-all">
                                    <input type="radio"
                                           name="answers[{{ $q['id'] }}]"
                                           value="{{ $opt }}"
                                           class="w-4 h-4 text-purple-600 border-slate-300 focus:ring-purple-500">
                                    <span class="text-xs md:text-sm font-semibold text-slate-700">
                                        <strong class="uppercase text-slate-900 mr-1">{{ $opt }}.</strong> {{ $q['options'][$opt] }}
                                    </span>
                                </label>
                            @endif
                        @endforeach
                    @elseif($q['type'] === 'essay')
                        <textarea name="answers[{{ $q['id'] }}]"
                                  rows="4"
                                  placeholder="Ketikkan jawaban Anda secara lengkap di sini..."
                                  class="w-full border border-slate-300 focus:border-purple-500 focus:ring-purple-500 rounded-xl p-4 text-xs md:text-sm shadow-inner"></textarea>
                    @endif
                </div>

            </div>
        @endforeach

        <div class="flex justify-end pt-4 pb-12">
            <button type="submit"
                    class="px-8 py-4 bg-purple-600 hover:bg-purple-700 text-white font-extrabold rounded-2xl shadow-lg hover:shadow-xl transition-all text-sm md:text-base inline-flex items-center gap-2 active:scale-[0.99]">
                💾 Kirim Jawaban Sekarang
            </button>
        </div>

    </form>
</div>

<script>
    // Menyimpan sisa waktu dari backend (dalam detik)
    let remainingSeconds = {{ $remainingSeconds }};
    const timerDisplay = document.getElementById('timer-display');
    const quizForm = document.getElementById('quiz-form');
    let isSubmitting = false;

    function formatTime(seconds) {
        let hrs = Math.floor(seconds / 3600);
        let mins = Math.floor((seconds % 3600) / 60);
        let secs = seconds % 60;

        return [
            hrs.toString().padStart(2, '0'),
            mins.toString().padStart(2, '0'),
            secs.toString().padStart(2, '0')
        ].join(':');
    }

    const interval = setInterval(function() {
        if (remainingSeconds <= 0) {
            clearInterval(interval);
            timerDisplay.innerText = "00:00:00";

            if (!isSubmitting) {
                isSubmitting = true;
                alert("Waktu habis! Jawaban Anda akan disubmit secara otomatis.");
                quizForm.submit();
            }
            return;
        }

        remainingSeconds--;
        timerDisplay.innerText = formatTime(remainingSeconds);

        // Jika sisa waktu di bawah 1 menit, ubah warna timer jadi merah dan tambahkan kedipan
        if (remainingSeconds < 60) {
            timerDisplay.classList.remove('text-amber-400');
            timerDisplay.classList.add('text-red-500', 'animate-pulse');
        }
    }, 1000);

    // Initial call to prevent 1 second delay
    timerDisplay.innerText = formatTime(remainingSeconds);

    // Handler Submit Form (Pencegahan Double-Submit & Validasi)
    quizForm.addEventListener('submit', function(e) {
        // Jika trigger otomatis (waktu habis), biarkan langsung submit
        if (remainingSeconds <= 0) return;

        // Jika user klik manual, munculkan konfirmasi pop-up
        const confirmSubmit = confirm("Apakah Anda yakin ingin menyelesaikan ujian ini? Pastikan semua soal telah diperiksa kembali.");

        if (!confirmSubmit) {
            e.preventDefault(); // Batalkan submit jika user memilih 'Cancel'
            return;
        }

        isSubmitting = true;

        // Nonaktifkan tombol agar tidak bisa diklik berkali-kali saat proses kirim data
        const submitBtn = quizForm.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '🔄 Mengirim Jawaban...';
            submitBtn.classList.add('opacity-70', 'cursor-not-allowed');
        }
    });
</script>
@endsection
