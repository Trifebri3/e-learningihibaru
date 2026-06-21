@extends('adminprogram.layouts.app')

@section('title', 'Log Aktivitas: ' . $participant->name)

@section('content')
<div class="space-y-8 max-w-5xl mx-auto">
    <!-- Back Navigation & Title -->
    <div>
        <a href="{{ route('adminprogram.users.index') }}" 
           class="text-xs font-extrabold text-emerald-600 hover:text-emerald-800 dark:text-emerald-450 transition-colors uppercase">&larr; Kembali ke Daftar User</a>
        <h1 class="text-2xl md:text-3xl font-black text-zinc-900 dark:text-zinc-100 tracking-tight mt-1 uppercase">
            Detail Profil & Log Aktivitas
        </h1>
    </div>

    <!-- Alert / Toast Notifications -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-900/50 text-emerald-800 dark:text-emerald-400 text-xs font-bold rounded-2xl flex items-center gap-2">
            <span>✅</span> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 dark:bg-rose-950/20 border border-rose-200 dark:border-rose-900/50 text-rose-800 dark:text-rose-455 text-xs font-bold rounded-2xl flex items-center gap-2">
            <span>❌</span> {{ session('error') }}
        </div>
    @endif

    <!-- USER PROFILE CARD -->
    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 p-6 shadow-sm flex flex-col md:flex-row gap-6 items-start">
        <!-- Avatar -->
        <div class="w-20 h-20 rounded-full bg-emerald-50 dark:bg-zinc-950 border border-emerald-100 dark:border-zinc-800 text-emerald-700 dark:text-emerald-400 flex items-center justify-center font-black text-2xl uppercase shadow-sm flex-shrink-0">
            {{ strtoupper(substr($participant->name, 0, 2)) }}
        </div>
        
        <!-- Info Details -->
        <div class="flex-grow space-y-4 w-full">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <h3 class="text-xs font-extrabold text-zinc-400 dark:text-zinc-555 uppercase tracking-wider">Nama Lengkap</h3>
                    <p class="text-base font-black text-zinc-900 dark:text-zinc-100">{{ $participant->name }}</p>
                </div>
                <div>
                    <h3 class="text-xs font-extrabold text-zinc-400 dark:text-zinc-555 uppercase tracking-wider">NIP / Nomor Induk</h3>
                    <p class="text-base font-black text-zinc-900 dark:text-zinc-100">{{ $participant->nip }}</p>
                </div>
                <div>
                    <h3 class="text-xs font-extrabold text-zinc-400 dark:text-zinc-555 uppercase tracking-wider">Alamat Email</h3>
                    <p class="text-sm font-bold text-zinc-600 dark:text-zinc-400">{{ $participant->email }}</p>
                </div>
            </div>

            <!-- Enrollment Programs Status -->
            <div class="border-t border-zinc-100 dark:border-zinc-800 pt-4">
                <h3 class="text-xs font-extrabold text-zinc-400 dark:text-zinc-555 uppercase tracking-wider mb-2.5">Partisipasi Program & Status</h3>
                <div class="flex flex-wrap gap-3">
                    @foreach($participantPrograms as $p)
                        <div class="bg-zinc-50 dark:bg-zinc-950 border border-zinc-100 dark:border-zinc-800 px-4 py-2.5 rounded-2xl flex items-center justify-between gap-6">
                            <div>
                                <span class="font-extrabold text-xs text-zinc-700 dark:text-zinc-300 block">{{ $p['name'] }}</span>
                                @if($p['status'] === 'deactivated')
                                    <span class="text-[9px] font-bold text-rose-500 italic mt-0.5 block" title="Alasan: {{ $p['reason'] ?? 'Tanpa alasan spesifik' }}">
                                        🚫 Dinonaktifkan: "{{ $p['reason'] ?? 'Tidak memenuhi syarat' }}"
                                    </span>
                                @else
                                    <span class="text-[9px] font-bold text-emerald-600 mt-0.5 block">
                                        ✅ Status Aktif
                                    </span>
                                @endif
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                @if($p['status'] === 'deactivated')
                                    <form method="POST" action="{{ route('adminprogram.programs.toggle_status', [$p['id'], $participant->id]) }}" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-[9px] font-black uppercase tracking-wider rounded-xl transition-all shadow-sm hover:shadow"
                                                onclick="return confirm('Apakah Anda yakin ingin mengaktifkan kembali akses belajar peserta ini?')">
                                            🔓 Aktifkan
                                        </button>
                                    </form>
                                @else
                                    <button onclick="openDeactivateModal({{ $p['id'] }}, {{ $participant->id }}, '{{ addslashes($participant->name) }}', '{{ addslashes($p['name']) }}')"
                                            class="px-2.5 py-1 bg-rose-600 hover:bg-rose-700 text-white text-[9px] font-black uppercase tracking-wider rounded-xl shadow-sm hover:shadow transition-all">
                                        🚫 Nonaktifkan
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- ACTIVITY LOG TIMELINE -->
    <div class="space-y-6">
        <div class="border-b border-zinc-200/60 dark:border-zinc-800/80 pb-3 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-wider">
                    Log Riwayat Aktivitas Belajar
                </h2>
                <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-wider">Semua aktivitas tercatat secara kronologis</p>
            </div>
            <span class="px-2.5 py-1 bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-350 text-[10px] font-black uppercase tracking-wider rounded-lg">
                {{ $logs->total() }} Aktivitas
            </span>
        </div>

        @if($logs->count() > 0)
            <div class="relative border-l border-zinc-200 dark:border-zinc-800/80 ml-4 md:ml-6 space-y-8 py-2">
                @foreach($logs as $log)
                    @php
                        // Styling based on activity type
                        $colorClass = 'bg-zinc-100 text-zinc-600 border-zinc-200';
                        $icon = '📌';
                        
                        if ($log->activity === 'Membaca Materi') {
                            $colorClass = 'bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-450 border-emerald-100 dark:border-emerald-900/50';
                            $icon = '📖';
                        } elseif ($log->activity === 'Mengumpulkan Tugas') {
                            $colorClass = 'bg-blue-50 dark:bg-blue-950/20 text-blue-600 dark:text-blue-450 border-blue-100 dark:border-blue-900/50';
                            $icon = '📝';
                        } elseif ($log->activity === 'Mengerjakan Kuis') {
                            $colorClass = 'bg-purple-50 dark:bg-purple-950/20 text-purple-600 dark:text-purple-450 border-purple-100 dark:border-purple-900/50';
                            $icon = '⏱️';
                        } elseif ($log->activity === 'Mengisi Presensi') {
                            $colorClass = 'bg-teal-50 dark:bg-teal-950/20 text-teal-600 dark:text-teal-450 border-teal-100 dark:border-teal-900/50';
                            $icon = '📍';
                        } elseif ($log->activity === 'Akses Dinonaktifkan') {
                            $colorClass = 'bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-455 border-rose-100 dark:border-rose-900/50';
                            $icon = '🚫';
                        } elseif ($log->activity === 'Akses Diaktifkan') {
                            $colorClass = 'bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-455 border-emerald-100 dark:border-emerald-900/50';
                            $icon = '🔓';
                        }
                    @endphp

                    <div class="relative pl-8 md:pl-10">
                        <!-- Dot circle marker on timeline -->
                        <span class="absolute -left-4 md:-left-5 top-1.5 flex items-center justify-center w-8 h-8 rounded-full border shadow-sm {{ $colorClass }} text-sm font-extrabold select-none">
                            {{ $icon }}
                        </span>

                        <div class="bg-white dark:bg-zinc-900 p-5 rounded-2xl border border-zinc-150 dark:border-zinc-800/80 shadow-sm hover:shadow transition-shadow">
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-1.5 mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-0.5 bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 text-[9px] font-black uppercase tracking-wider rounded-md">
                                        {{ $log->activity }}
                                    </span>
                                </div>
                                <span class="text-[10px] font-bold text-zinc-400 dark:text-zinc-555">
                                    ⏰ {{ $log->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                </span>
                            </div>
                            <p class="text-xs font-semibold text-zinc-700 dark:text-zinc-300 leading-relaxed">
                                {!! e($log->details) !!}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Timeline Pagination -->
            @if($logs->hasPages())
                <div class="pt-4 border-t border-zinc-200/60 dark:border-zinc-800/80">
                    {{ $logs->links() }}
                </div>
            @endif
        @else
            <div class="p-8 text-center bg-zinc-50 dark:bg-zinc-900 border border-dashed border-zinc-200 dark:border-zinc-800 rounded-3xl">
                <p class="text-zinc-400 italic text-xs font-semibold">Belum ada aktivitas belajar yang tercatat untuk peserta ini.</p>
            </div>
        @endif
    </div>
</div>

<!-- DEACTIVATION REASON MODAL -->
<div id="deactivate-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 shadow-2xl w-full max-w-md overflow-hidden transform transition-all duration-300 scale-95 opacity-0" id="modal-container">
        
        <div class="px-6 py-4 border-b border-zinc-100 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-950/20 flex justify-between items-center">
            <h3 class="text-sm font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-wider">Nonaktifkan Akses Peserta</h3>
            <button onclick="closeDeactivateModal()" class="text-zinc-400 hover:text-zinc-650 transition text-lg">&times;</button>
        </div>

        <form id="deactivate-form" method="POST" action="" class="p-6 space-y-4">
            @csrf
            <div>
                <p class="text-xs text-zinc-500 font-semibold mb-2">Nama Peserta:</p>
                <p id="deactivate-user-name" class="font-extrabold text-zinc-900 dark:text-zinc-150 text-sm bg-zinc-50 dark:bg-zinc-950/30 px-3 py-2 rounded-xl border border-zinc-100 dark:border-zinc-800"></p>
            </div>
            
            <div>
                <p class="text-xs text-zinc-500 font-semibold mb-2">Program:</p>
                <p id="deactivate-program-name" class="font-extrabold text-zinc-900 dark:text-zinc-150 text-xs bg-zinc-50 dark:bg-zinc-950/30 px-3 py-2 rounded-xl border border-zinc-100 dark:border-zinc-800"></p>
            </div>

            <div>
                <label for="reason" class="text-xs text-zinc-500 font-semibold block mb-2">Alasan Penonaktifan:</label>
                <textarea id="reason" name="reason" rows="3" required placeholder="Tuliskan alasan penonaktifan peserta (contoh: Nilai kuis di bawah standar, kehadiran di bawah 80%)..."
                          class="w-full px-4 py-3 bg-white dark:bg-zinc-900 border border-zinc-250 dark:border-zinc-850 text-xs font-semibold rounded-2xl focus:ring-1 focus:ring-rose-500 focus:outline-none transition-all text-zinc-800 dark:text-zinc-200"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeDeactivateModal()"
                        class="px-4 py-2.5 bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 text-xs font-bold rounded-xl hover:bg-zinc-200 dark:hover:bg-zinc-750 transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-lg transition-all">
                    🚫 Nonaktifkan Akses
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openDeactivateModal(programId, userId, userName, programName) {
        const formAction = `{{ url('adminprogram/programs') }}/${programId}/users/${userId}/toggle-status`;
        
        document.getElementById('deactivate-form').setAttribute('action', formAction);
        document.getElementById('deactivate-user-name').innerText = userName;
        document.getElementById('deactivate-program-name').innerText = programName;
        
        const modal = document.getElementById('deactivate-modal');
        const container = document.getElementById('modal-container');
        
        modal.classList.remove('hidden');
        setTimeout(() => {
            container.classList.remove('scale-95', 'opacity-0');
            container.classList.add('scale-100', 'opacity-100');
        }, 50);
    }

    function closeDeactivateModal() {
        const modal = document.getElementById('deactivate-modal');
        const container = document.getElementById('modal-container');
        
        container.classList.remove('scale-100', 'opacity-100');
        container.classList.add('scale-95', 'opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            document.getElementById('reason').value = '';
        }, 200);
    }
</script>
@endsection
