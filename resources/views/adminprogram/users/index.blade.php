@extends('adminprogram.layouts.app')

@section('title', 'Kelola User & Aktivitas')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div>
        <h1 class="text-2xl md:text-3xl font-black text-zinc-900 dark:text-zinc-100 tracking-tight uppercase">
            Kelola User & Peserta
        </h1>
        <p class="text-xs font-bold text-zinc-400 dark:text-zinc-500 uppercase mt-0.5">
            Daftar peserta aktif dan riwayat log aktivitas belajar program
        </p>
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

    <!-- FILTER & SEARCH PANEL -->
    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 p-5 shadow-sm">
        <form method="GET" action="{{ request()->url() }}" class="flex flex-col md:flex-row gap-4 items-end justify-between">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 w-full">
                <!-- Search -->
                <div>
                    <label for="search" class="block text-[10px] font-extrabold text-zinc-400 dark:text-zinc-500 uppercase tracking-wider mb-1.5">Cari Peserta</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari nama atau NIP..." 
                           class="w-full px-3.5 py-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-xs font-semibold rounded-xl focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-all text-zinc-800 dark:text-zinc-200">
                </div>

                <!-- Program Filter -->
                <div>
                    <label for="program_id" class="block text-[10px] font-extrabold text-zinc-400 dark:text-zinc-500 uppercase tracking-wider mb-1.5">Program Kelas</label>
                    <select name="program_id" id="program_id" class="w-full px-3 py-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-xs font-semibold focus:ring-1 focus:ring-emerald-500 focus:outline-none rounded-xl transition-all text-zinc-800 dark:text-zinc-200">
                        <option value="">Semua Program</option>
                        @foreach($programs as $prog)
                            <option value="{{ $prog['id'] }}" {{ request('program_id') == $prog['id'] ? 'selected' : '' }}>
                                {{ $prog['name'] ?? $prog['program_name'] ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label for="status" class="block text-[10px] font-extrabold text-zinc-400 dark:text-zinc-500 uppercase tracking-wider mb-1.5">Status Belajar</label>
                    <select name="status" id="status" class="w-full px-3 py-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-xs font-semibold focus:ring-1 focus:ring-emerald-500 focus:outline-none rounded-xl transition-all text-zinc-800 dark:text-zinc-200">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="deactivated" {{ request('status') === 'deactivated' ? 'selected' : '' }}>Dinonaktifkan</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-2 w-full md:w-auto mt-2 md:mt-0">
                <button type="submit" class="w-full md:w-auto px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-md transition-all">
                    Terapkan
                </button>
                <a href="{{ request()->url() }}" class="w-full md:w-auto px-4 py-2.5 bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 text-xs font-bold rounded-xl transition-all text-center flex items-center justify-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- USERS TABLE -->
    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-850">
                <thead class="bg-zinc-50/50 dark:bg-zinc-950/25">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-black text-zinc-400 uppercase tracking-wider">Nama Peserta</th>
                        <th class="px-6 py-4 text-left text-xs font-black text-zinc-400 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-black text-zinc-400 uppercase tracking-wider">Partisipasi Program & Status</th>
                        <th class="px-6 py-4 text-center text-xs font-black text-zinc-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800/60">
                    @forelse($users as $u)
                        <tr class="hover:bg-zinc-50/30 dark:hover:bg-zinc-950/10 transition">
                            <!-- Avatar, Name & NIP -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-zinc-100 dark:bg-zinc-855 text-zinc-750 dark:text-zinc-300 flex items-center justify-center font-extrabold text-xs uppercase shadow-sm">
                                        {{ strtoupper(substr($u['name'], 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-extrabold text-zinc-950 dark:text-zinc-100 text-sm leading-snug">{{ $u['name'] }}</div>
                                        <div class="text-[10px] text-zinc-400 font-bold">NIP: {{ $u['nip'] ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Email -->
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-zinc-600 dark:text-zinc-400 font-semibold">
                                {{ $u['email'] }}
                            </td>

                            <!-- Programs & Local Access Status -->
                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-1.5 max-w-xs">
                                    @foreach($u['programs'] as $p)
                                        <div class="flex items-center justify-between gap-3 text-xs bg-zinc-50 dark:bg-zinc-950/40 border border-zinc-100 dark:border-zinc-850 px-2.5 py-1 rounded-xl">
                                            <span class="font-bold text-zinc-700 dark:text-zinc-300 truncate">{{ $p['name'] }}</span>
                                            <div class="flex items-center gap-1.5 flex-shrink-0">
                                                @if($p['status'] === 'deactivated')
                                                    <span class="px-2 py-0.5 bg-rose-100 dark:bg-rose-950/35 text-rose-800 dark:text-rose-455 text-[8px] font-black uppercase tracking-wider rounded" title="Alasan: {{ $p['reason'] ?? 'Tanpa alasan spesifik' }}">
                                                        🚫 Deactivated
                                                    </span>
                                                    <form method="POST" action="{{ route('adminprogram.programs.toggle_status', [$p['id'], $u['id']]) }}" class="inline">
                                                        @csrf
                                                        <button type="submit" 
                                                                class="px-2 py-0.5 bg-emerald-600 hover:bg-emerald-700 text-white text-[8px] font-black uppercase tracking-widest rounded transition-all shadow-sm hover:shadow"
                                                                onclick="return confirm('Apakah Anda yakin ingin mengaktifkan kembali akses belajar peserta ini?')">
                                                            🔓 Activate
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="px-2 py-0.5 bg-emerald-100 dark:bg-emerald-950/35 text-emerald-800 dark:text-emerald-455 text-[8px] font-black uppercase tracking-wider rounded">
                                                        ✅ Active
                                                    </span>
                                                    <button onclick="openDeactivateModal({{ $p['id'] }}, {{ $u['id'] }}, '{{ addslashes($u['name']) }}', '{{ addslashes($p['name']) }}')"
                                                            class="px-2 py-0.5 bg-rose-600 hover:bg-rose-700 text-white text-[8px] font-black uppercase tracking-widest rounded shadow-sm hover:shadow transition-all">
                                                        🚫 Deactivate
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <a href="{{ route('adminprogram.users.show', $u['id']) }}" 
                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-black uppercase tracking-wider rounded-xl shadow-md transition-all">
                                    <span>🕒 Log Aktivitas</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-zinc-400 italic">
                                Belum ada peserta terdaftar dalam program yang Anda kelola.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        @if($users->hasPages())
            <div class="px-6 py-4 border-t border-zinc-100 dark:border-zinc-800 bg-zinc-50/30 dark:bg-zinc-950/10">
                {{ $users->links() }}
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
