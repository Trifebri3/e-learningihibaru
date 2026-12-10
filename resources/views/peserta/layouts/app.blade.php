<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LMS Dashboard') - Institut Hijau Indonesia</title>

    @php
        $progTheme = $activeProgramTheme ?? \App\Support\ProgramTheme::palette(null);
        $progShades = $progTheme['shades'];
        $useCustomProgramTheme = !($progTheme['is_default'] ?? true);
    @endphp

    <!-- Tailwind CSS dengan Konfigurasi Tema Kustom (Light & Dark Mode + Tone Warna Program) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class', // Mengaktifkan dark mode berbasis class 'dark' di tag <html>
            theme: {
                extend: {
                    colors: {
                        @if($useCustomProgramTheme)
                        emerald: @json($progShades),
                        teal: @json($progShades),
                        green: @json($progShades),
                        eco: {
                            50: '{{ $progShades['50'] }}',
                            100: '{{ $progShades['100'] }}',
                            200: '{{ $progShades['200'] }}',
                            300: '{{ $progShades['300'] }}',
                            400: '{{ $progShades['400'] }}',
                            500: '{{ $progShades['500'] }}',
                            600: '{{ $progShades['600'] }}',
                            700: '{{ $progShades['700'] }}',
                            800: '{{ $progShades['800'] }}',
                            900: '{{ $progShades['900'] }}',
                        },
                        @else
                        eco: {
                            50: '#f4f7f4',
                            100: '#e6ede6',
                            200: '#ccdccd',
                            600: '#4a7c59',
                            700: '#3b6347',
                            800: '#2b4c36',
                            900: '#1b3022',
                        },
                        @endif
                        // Background Off-White hangat khas alam
                        nature: '#faf9f5'
                    }
                }
            }
        }
    </script>
    <style data-program-theme="{{ $progTheme['hex'] }}">
        :root {
            --emerald-primary: {{ $progShades['600'] }};
            --prog-50: {{ $progShades['50'] }};
            --prog-100: {{ $progShades['100'] }};
            --prog-200: {{ $progShades['200'] }};
            --prog-600: {{ $progShades['600'] }};
            --prog-700: {{ $progShades['700'] }};
            --prog-800: {{ $progShades['800'] }};
            --prog-900: {{ $progShades['900'] }};
            --prog-rgb: {{ $progTheme['rgb'] }};
        }
    </style>

    <!-- Skrip Inisialisasi Deteksi Tema (Mencegah Layar Berkedip Saat Reload) -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-nature dark:bg-zinc-950 text-eco-900 dark:text-zinc-100 font-sans antialiased min-h-screen flex flex-col transition-colors duration-300">

    <!-- Komponen Header Transparan & Sticky -->
    @include('peserta.layouts.header')

    <!-- Tombol Mengambang Pengubah Tema (Floating Theme Switcher) -->
    <div class="fixed bottom-20 md:bottom-6 right-6 z-50">
        <button onclick="toggleTheme()"
                id="theme-toggle-btn"
                class="p-3.5 bg-white dark:bg-zinc-900 text-eco-600 dark:text-emerald-400 rounded-full shadow-[0_4px_20px_rgba(0,0,0,0.1)] dark:shadow-[0_4px_20px_rgba(0,0,0,0.4)] border border-eco-100 dark:border-zinc-800 focus:outline-none hover:scale-110 active:scale-95 transition-all duration-200"
                aria-label="Ubah Tema">
            <!-- Icon Matahari (Muncul saat Dark Mode) -->
            <svg id="sun-icon" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707m2.828 9.9a5 5 0 117.072 0l-7.072 0z" />
            </svg>
            <!-- Icon Bulan (Muncul saat Light Mode) -->
            <svg id="moon-icon" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
        </button>
    </div>

    <!-- Area Konten Utama -->
    <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10">
        <!-- Struktur pembungkus transisi halaman agar konten tampil halus -->
        <div class="opacity-100 transition-opacity duration-300">
            @yield('content')
        </div>
    </main>

    <!-- Komponen Footer Responsif (Desktop & Mobile Bottom Nav) -->
    @include('peserta.layouts.footer')

    <!-- Floating AI Learning Buddy Widget -->
    <div id="ai-buddy-widget" class="fixed bottom-20 md:bottom-6 left-6 z-50">
        <button type="button" onclick="document.getElementById('ai-buddy-panel').classList.toggle('hidden')"
                class="flex items-center gap-2 px-4 py-3 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-lg transition-transform hover:scale-105 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
            <span>AI Buddy</span>
        </button>

        <div id="ai-buddy-panel" class="hidden mt-3 w-80 sm:w-96 bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl border border-slate-200 dark:border-zinc-800 overflow-hidden">
            <div class="px-4 py-3 bg-emerald-600 text-white flex items-center justify-between">
                <div>
                    <div class="text-xs font-black">AI Learning Buddy</div>
                    <div class="text-[10px] text-emerald-100">Pendamping Materi &amp; Progres Belajarmu</div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="openCareReport()" class="px-2 py-1 rounded-lg bg-white/20 hover:bg-white/30 text-[10px] font-bold text-white cursor-pointer">Lapor CARE</button>
                    <button type="button" onclick="document.getElementById('ai-buddy-panel').classList.add('hidden')" class="text-xs font-bold text-emerald-100 hover:text-white cursor-pointer">Tutup</button>
                </div>
            </div>
            <div id="ai-buddy-messages" class="p-4 space-y-2.5 max-h-64 overflow-y-auto text-xs bg-slate-50 dark:bg-zinc-950">
                <div class="p-3 rounded-xl bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 text-slate-700 dark:text-zinc-200">
                    Halo! Tanyakan materi kelas, progres kehadiran/tugas/nilai, atau minta rekomendasi belajar.
                </div>
            </div>
            <form onsubmit="askAiBuddy(event)" class="p-3 border-t border-slate-200 dark:border-zinc-800 flex gap-2 bg-white dark:bg-zinc-900">
                <input id="ai-buddy-input" type="text" placeholder="Tanya AI Buddy..." class="flex-1 px-3 py-2 rounded-xl border border-slate-200 dark:border-zinc-700 dark:bg-zinc-800 text-xs" required>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold cursor-pointer">Kirim</button>
            </form>
        </div>
    </div>
    <script>
        async function askAiBuddy(e) {
            e.preventDefault();
            const input = document.getElementById('ai-buddy-input');
            const box = document.getElementById('ai-buddy-messages');
            const q = (input.value || '').trim();
            if (!q) return;
            input.value = '';
            box.insertAdjacentHTML('beforeend', `<div class="p-2.5 rounded-xl bg-emerald-600 text-white ml-6 text-right font-semibold">${q.replace(/</g, '&lt;')}</div>`);
            box.scrollTop = box.scrollHeight;
            try {
                const res = await fetch('{{ route('participant.ai-buddy.ask') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ question: q })
                });
                const data = await res.json();
                const ans = (data.answer || 'Maaf, belum dapat memproses pertanyaan.').replace(/</g, '&lt;');
                box.insertAdjacentHTML('beforeend', `<div class="p-3 rounded-xl bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 text-slate-700 dark:text-zinc-200 mr-4">${ans}</div>`);
            } catch (err) {
                box.insertAdjacentHTML('beforeend', `<div class="p-2.5 rounded-xl bg-rose-50 text-rose-700 text-xs">Gagal menghubungi AI Buddy.</div>`);
            }
            box.scrollTop = box.scrollHeight;
        }

        async function openCareReport() {
            const subject = prompt('Judul kendala / bantuan yang ingin dilaporkan ke CARE:');
            if (!subject) return;
            const description = prompt('Jelaskan detail kendala Anda:');
            if (!description) return;
            const res = await fetch('{{ route('participant.care.submit') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ service_type: 'technical_support', subject, description, page_url: window.location.href })
            });
            const data = await res.json();
            const box = document.getElementById('ai-buddy-messages');
            if (data.success && data.ticket) {
                box.insertAdjacentHTML('beforeend', `<div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs">Tiket CARE dibuat: <strong>${data.ticket.ticket_number}</strong>. <a href="${data.ticket.tracking_url}" target="_blank" class="underline font-bold">Lacak Tiket</a></div>`);
            } else {
                box.insertAdjacentHTML('beforeend', `<div class="p-2.5 rounded-xl bg-rose-50 text-rose-700 text-xs">${data.message || 'Gagal mengirim tiket ke CARE.'}</div>`);
            }
            box.scrollTop = box.scrollHeight;
        }
    </script>

    <!-- JavaScript Pengontrol Logika Pergantian Tema -->
    <script>
        const sunIcon = document.getElementById('sun-icon');
        const moonIcon = document.getElementById('moon-icon');

        function updateIcons() {
            if (document.documentElement.classList.contains('dark')) {
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
            } else {
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            }
        }

        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
            updateIcons();
        }

        // Jalankan fungsi ikon saat pertama kali halaman dimuat
        document.addEventListener('DOMContentLoaded', updateIcons);
    </script>

    @if(isset($pendingEvaluations) && $pendingEvaluations->count() > 0)
        @php
            $currentEval = $pendingEvaluations->first();
        @endphp
        <!-- Modal Backdrop -->
        <div id="mandatory-eval-modal" class="fixed inset-0 z-[9999] bg-zinc-950/80 backdrop-blur-md flex items-center justify-center p-4 overflow-y-auto">
            <!-- Modal Card -->
            <div class="bg-white dark:bg-zinc-900 w-full max-w-2xl rounded-3xl border border-emerald-100 dark:border-zinc-800 shadow-[0_20px_50px_rgba(4,120,87,0.15)] overflow-hidden transition-all transform scale-100 my-8">
                <!-- Header Gradient -->
                <div class="bg-gradient-to-r from-emerald-800 to-teal-900 p-6 md:p-8 text-white relative">
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-emerald-500/20 via-transparent to-transparent"></div>
                    <div class="relative z-10 space-y-1">
                        <span class="inline-block px-2.5 py-0.5 bg-rose-500 text-white font-extrabold text-[9px] uppercase tracking-widest rounded-md animate-pulse">Wajib Diisi</span>
                        <h2 class="text-xl md:text-2xl font-black uppercase tracking-tight">{{ $currentEval->title }}</h2>
                        @if($currentEval->description)
                            <p class="text-xs text-emerald-100/80 leading-relaxed font-semibold pt-1">{{ $currentEval->description }}</p>
                        @endif
                    </div>
                </div>

                <!-- Form Body -->
                <form id="mandatory-eval-form" onsubmit="submitEvalForm(event, '{{ route('participant.evaluations.submit', $currentEval->id) }}')" class="p-6 md:p-8 space-y-6">
                    @csrf
                    <div id="eval-error-alert" class="hidden p-4 bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900/50 rounded-2xl flex items-center gap-3">
                        <span class="text-rose-600 text-base">⚠️</span>
                        <p id="eval-error-text" class="text-xs font-extrabold text-rose-800 dark:text-rose-450"></p>
                    </div>

                    <div class="space-y-6 max-h-[50vh] overflow-y-auto pr-2">
                        @foreach($currentEval->questions as $qIndex => $q)
                            <div class="space-y-2.5">
                                <label class="block text-sm font-extrabold text-zinc-900 dark:text-zinc-100 leading-snug">
                                    {{ $qIndex + 1 }}. {{ $q->question_text }}
                                    @if($q->is_required)
                                        <span class="text-rose-500">*</span>
                                    @endif
                                </label>

                                <!-- Render berdasarkan tipe pertanyaan -->
                                @if($q->question_type === 'scale')
                                    <div class="space-y-1.5 max-w-md">
                                        <div class="flex justify-between text-[10px] text-zinc-400 dark:text-zinc-500 font-extrabold px-1">
                                            <span>{{ $q->options['min_label'] ?? 'Kurang' }}</span>
                                            <span>{{ $q->options['max_label'] ?? 'Sangat Baik' }}</span>
                                        </div>
                                        <div class="flex items-center justify-between gap-1 bg-zinc-50 dark:bg-zinc-950 p-2.5 rounded-2xl border border-zinc-200/60 dark:border-zinc-850">
                                            @for($i = ($q->options['min'] ?? 1); $i <= ($q->options['max'] ?? 5); $i++)
                                                <label class="flex flex-col items-center gap-1.5 cursor-pointer flex-1 group">
                                                    <input type="radio" name="answers[{{ $q->id }}]" value="{{ $i }}" {{ $q->is_required && $i === 3 ? 'checked' : '' }}
                                                           class="w-4 h-4 text-emerald-600 focus:ring-emerald-500 border-zinc-300 dark:border-zinc-800 bg-white dark:bg-zinc-900">
                                                    <span class="text-xs font-black text-zinc-500 group-hover:text-emerald-600 transition-colors">{{ $i }}</span>
                                                </label>
                                            @endfor
                                        </div>
                                    </div>

                                @elseif($q->question_type === 'text')
                                    <textarea name="answers[{{ $q->id }}]" {{ $q->is_required ? 'required' : '' }} rows="3" placeholder="Ketik tanggapan Anda di sini..."
                                              class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-850 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 rounded-2xl text-xs font-semibold transition-all"></textarea>

                                @elseif($q->question_type === 'single_choice')
                                    <div class="space-y-2.5">
                                        @foreach(($q->options ?? []) as $optIndex => $opt)
                                            <label class="flex items-center gap-3 px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200/60 dark:border-zinc-850 rounded-2xl cursor-pointer hover:border-emerald-500/50 hover:bg-emerald-50/10 transition-all">
                                                <input type="radio" name="answers[{{ $q->id }}]" value="{{ $opt }}" {{ $q->is_required && $optIndex === 0 ? 'checked' : '' }}
                                                       class="w-4 h-4 text-emerald-600 focus:ring-emerald-500 border-zinc-300 dark:border-zinc-800 bg-white dark:bg-zinc-900">
                                                <span class="text-xs font-bold text-zinc-700 dark:text-zinc-300">{{ $opt }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                @elseif($q->question_type === 'multiple_choice')
                                    <div class="space-y-2.5">
                                        @foreach(($q->options ?? []) as $optIndex => $opt)
                                            <label class="flex items-center gap-3 px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200/60 dark:border-zinc-850 rounded-2xl cursor-pointer hover:border-emerald-500/50 hover:bg-emerald-50/10 transition-all">
                                                <input type="checkbox" name="answers[{{ $q->id }}][]" value="{{ $opt }}"
                                                       class="w-4 h-4 text-emerald-600 rounded focus:ring-emerald-500 border-zinc-300 dark:border-zinc-800 bg-white dark:bg-zinc-900">
                                                <span class="text-xs font-bold text-zinc-700 dark:text-zinc-300">{{ $opt }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <!-- Footer / Action -->
                    <div class="pt-4 border-t border-zinc-100 dark:border-zinc-800 flex items-center justify-end">
                        <button type="submit" id="submit-eval-btn"
                                class="w-full sm:w-auto px-8 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center gap-2">
                            <span id="btn-text">Kirim Evaluasi</span>
                            <svg id="btn-spinner" class="hidden animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- JS submission logic -->
        <script>
            function submitEvalForm(event, actionUrl) {
                event.preventDefault();
                
                const form = document.getElementById('mandatory-eval-form');
                const btn = document.getElementById('submit-eval-btn');
                const btnText = document.getElementById('btn-text');
                const btnSpinner = document.getElementById('btn-spinner');
                const errorAlert = document.getElementById('eval-error-alert');
                const errorText = document.getElementById('eval-error-text');

                // Show loading
                btn.disabled = true;
                btnText.textContent = "Mengirim...";
                btnSpinner.classList.remove('hidden');
                errorAlert.classList.add('hidden');

                const formData = new FormData(form);

                fetch(actionUrl, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json().then(data => ({ status: response.status, data })))
                .then(({ status, data }) => {
                    if (status === 200 && data.success) {
                        // Success: reload the page to check if there are other pending evals or to continue
                        alert(data.message);
                        window.location.reload();
                    } else {
                        // Error: display the validation or server error
                        errorText.textContent = data.message || "Terjadi kesalahan pada server.";
                        errorAlert.classList.remove('hidden');
                        
                        // Reset button
                        btn.disabled = false;
                        btnText.textContent = "Kirim Evaluasi";
                        btnSpinner.classList.add('hidden');
                    }
                })
                .catch(err => {
                    console.error(err);
                    errorText.textContent = "Gagal menghubungi server. Silakan periksa koneksi internet Anda.";
                    errorAlert.classList.remove('hidden');
                    
                    // Reset button
                    btn.disabled = false;
                    btnText.textContent = "Kirim Evaluasi";
                    btnSpinner.classList.add('hidden');
                });
            }
        </script>
    @endif

    <x-system-notifications />
    <x-session-keepalive :protected="true" />
</body>
</html>
