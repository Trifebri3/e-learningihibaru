@extends('adminprogram.layouts.app')

@section('title', 'Monitoring Program: ' . ($program['name'] ?? $program['program_name'] ?? ''))

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <a href="{{ route('adminprogram.dashboard') }}" 
               class="text-xs font-extrabold text-emerald-600 hover:text-emerald-800 dark:text-emerald-450 transition-colors uppercase">&larr; Kembali ke Dashboard</a>
            <h1 class="text-2xl md:text-3xl font-black text-zinc-900 dark:text-zinc-100 tracking-tight mt-1 uppercase">
                Monitoring Progres Belajar
            </h1>
            <p class="text-xs font-bold text-zinc-400 dark:text-zinc-500 uppercase mt-0.5">
                {{ $program['name'] ?? $program['program_name'] ?? '' }}
            </p>
        </div>
    </div>

    <!-- Alert / Toast Notifications -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-900/50 text-emerald-800 dark:text-emerald-400 text-xs font-bold rounded-2xl flex items-center gap-2">
            <span>✅</span> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 dark:bg-rose-950/20 border border-rose-200 dark:border-rose-900/50 text-rose-800 dark:text-rose-400 text-xs font-bold rounded-2xl flex items-center gap-2">
            <span>❌</span> {{ session('error') }}
        </div>
    @endif

    <!-- CRITICAL USERS PANEL (BUBBLED TO THE VERY TOP) -->
    <div class="space-y-4">
        <div class="flex items-center gap-2 border-b border-rose-100 dark:border-rose-950/50 pb-2">
            <span class="text-lg">🚨</span>
            <h2 class="text-base font-black text-rose-700 dark:text-rose-400 uppercase tracking-wider">
                Peserta Kritis (Butuh Pendampingan / Penindakan)
            </h2>
            <span class="ml-2 px-2.5 py-0.5 bg-rose-100 dark:bg-rose-950/30 text-rose-700 dark:text-rose-400 text-[10px] font-black uppercase tracking-wider rounded-lg">
                {{ count($criticalUsers) }} Peserta
            </span>
        </div>

        @if(count($criticalUsers) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($criticalUsers as $crit)
                    <div class="bg-gradient-to-br from-rose-50 to-white dark:from-zinc-900/40 dark:to-zinc-900 border border-rose-200/60 dark:border-rose-950/40 p-5 rounded-3xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                        <div class="space-y-4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-rose-100 dark:bg-rose-950/30 text-rose-700 dark:text-rose-400 flex items-center justify-center font-black text-sm uppercase">
                                        {{ strtoupper(substr($crit['name'], 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="font-extrabold text-zinc-900 dark:text-zinc-100 text-sm leading-tight truncate">{{ $crit['name'] }}</h3>
                                        <p class="text-[9px] text-zinc-400 font-bold">NIP: {{ $crit['nip'] ?? '-' }}</p>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 bg-rose-100 dark:bg-rose-950/30 text-rose-700 dark:text-rose-400 text-[8px] font-black uppercase tracking-widest rounded-md">
                                    KRITIS
                                </span>
                            </div>

                            <!-- Critical stats -->
                            <div class="grid grid-cols-2 gap-4 pt-3 border-t border-rose-100/60 dark:border-zinc-800 text-[10px] font-bold">
                                <div>
                                    <span class="text-zinc-400 block font-semibold">Progres Program</span>
                                    <span class="text-rose-600 dark:text-rose-400 text-sm font-black">{{ $crit['overall_completion'] }}%</span>
                                </div>
                                <div>
                                    <span class="text-zinc-400 block font-semibold">Kehadiran</span>
                                    <span class="{{ $crit['attendance_percent'] < 80 ? 'text-rose-600 dark:text-rose-400' : 'text-zinc-700 dark:text-zinc-300' }} text-sm font-black">{{ $crit['attendance_percent'] }}%</span>
                                </div>
                                <div>
                                    <span class="text-zinc-400 block font-semibold">Tugas Ditolak</span>
                                    <span class="{{ $crit['rejection_count'] >= 2 ? 'text-rose-600 dark:text-rose-400' : 'text-zinc-700 dark:text-zinc-300' }} text-sm font-black">{{ $crit['rejection_count'] }} Tugas</span>
                                </div>
                                <div>
                                    <span class="text-zinc-400 block font-semibold">Nilai Rata-rata</span>
                                    <span class="text-zinc-850 dark:text-zinc-100 text-sm font-black">{{ $crit['overall_gpa'] ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="mt-5 pt-3 border-t border-rose-100/60 dark:border-zinc-800/60 flex items-center justify-between gap-3">
                            <a href="{{ route('adminprogram.programs.user_report', [$program['id'], $crit['id']]) }}" 
                               class="px-3 py-2 bg-zinc-950 hover:bg-zinc-900 text-white text-[9px] font-black uppercase tracking-wider rounded-xl transition-all">
                                📄 E-Raport
                            </a>
                            <button onclick="openDeactivateModal({{ $crit['id'] }}, '{{ addslashes($crit['name']) }}')"
                                    class="px-3 py-2 bg-rose-600 hover:bg-rose-700 text-white text-[9px] font-black uppercase tracking-wider rounded-xl shadow-md transition-all">
                                🚫 Nonaktifkan
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-6 text-center bg-emerald-50/20 dark:bg-zinc-900 border border-dashed border-emerald-100 dark:border-zinc-800 rounded-3xl">
                <p class="text-emerald-700 dark:text-emerald-400 text-xs font-extrabold uppercase">✨ Luar Biasa! Tidak ada peserta kritis saat ini.</p>
            </div>
        @endif
    </div>

    <!-- ALL PARTICIPANTS TABLE -->
    <div class="space-y-4">
        <div class="border-b border-zinc-200/60 dark:border-zinc-800/80 pb-3">
            <h2 class="text-base font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-wider">
                Daftar Progres Seluruh Peserta
            </h2>
            <p class="text-[11px] text-zinc-400 font-semibold">Semua peserta terdaftar dalam program ini</p>
        </div>

        <!-- FILTER & SORT PANEL -->
        <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 p-5 mb-6 shadow-sm">
            <form method="GET" action="{{ request()->url() }}" class="flex flex-col md:flex-row gap-4 items-end justify-between">
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 w-full">
                    <!-- Search -->
                    <div>
                        <label for="search" class="block text-[10px] font-extrabold text-zinc-400 dark:text-zinc-555 uppercase tracking-wider mb-1.5">Cari Peserta</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari nama atau NIP..." 
                               class="w-full px-3.5 py-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-xs font-semibold rounded-xl focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-all">
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label for="status" class="block text-[10px] font-extrabold text-zinc-400 dark:text-zinc-555 uppercase tracking-wider mb-1.5">Status Belajar</label>
                        <select name="status" id="status" class="w-full px-3 py-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-xs font-semibold focus:ring-1 focus:ring-emerald-500 focus:outline-none rounded-xl transition-all">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="deactivated" {{ request('status') === 'deactivated' ? 'selected' : '' }}>Dinonaktifkan</option>
                        </select>
                    </div>

                    <!-- Critical Filter -->
                    <div>
                        <label for="is_critical" class="block text-[10px] font-extrabold text-zinc-400 dark:text-zinc-555 uppercase tracking-wider mb-1.5">Kondisi Peserta</label>
                        <select name="is_critical" id="is_critical" class="w-full px-3 py-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-xs font-semibold focus:ring-1 focus:ring-emerald-500 focus:outline-none rounded-xl transition-all">
                            <option value="">Semua Kondisi</option>
                            <option value="yes" {{ request('is_critical') === 'yes' ? 'selected' : '' }}>Hanya Kritis</option>
                        </select>
                    </div>

                    <!-- Sorting -->
                    <div>
                        <label for="sort_by" class="block text-[10px] font-extrabold text-zinc-400 dark:text-zinc-555 uppercase tracking-wider mb-1.5">Urutkan</label>
                        <select name="sort_by" id="sort_by" class="w-full px-3 py-2 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-xs font-semibold focus:ring-1 focus:ring-emerald-500 focus:outline-none rounded-xl transition-all">
                            <option value="name_asc" {{ request('sort_by') === 'name_asc' ? 'selected' : '' }}>Nama (A-Z)</option>
                            <option value="name_desc" {{ request('sort_by') === 'name_desc' ? 'selected' : '' }}>Nama (Z-A)</option>
                            <option value="completion_desc" {{ request('sort_by') === 'completion_desc' ? 'selected' : '' }}>Progres Tertinggi</option>
                            <option value="completion_asc" {{ request('sort_by') === 'completion_asc' ? 'selected' : '' }}>Progres Terendah</option>
                            <option value="attendance_desc" {{ request('sort_by') === 'attendance_desc' ? 'selected' : '' }}>Kehadiran Tertinggi</option>
                            <option value="attendance_asc" {{ request('sort_by') === 'attendance_asc' ? 'selected' : '' }}>Kehadiran Terendah</option>
                            <option value="rejection_desc" {{ request('sort_by') === 'rejection_desc' ? 'selected' : '' }}>Tugas Ditolak Terbanyak</option>
                            <option value="rejection_asc" {{ request('sort_by') === 'rejection_asc' ? 'selected' : '' }}>Tugas Ditolak Tersedikit</option>
                            <option value="gpa_desc" {{ request('sort_by') === 'gpa_desc' ? 'selected' : '' }}>Nilai Rata-rata Tertinggi</option>
                            <option value="gpa_asc" {{ request('sort_by') === 'gpa_asc' ? 'selected' : '' }}>Nilai Rata-rata Terendah</option>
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

        <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-850" id="participants-table">
                    <thead class="bg-zinc-50/50 dark:bg-zinc-950/25">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-black text-zinc-400 uppercase tracking-wider">Nama Peserta</th>
                            <th class="px-6 py-4 text-left text-xs font-black text-zinc-400 uppercase tracking-wider">Progres Program</th>
                            <th class="px-6 py-4 text-left text-xs font-black text-zinc-400 uppercase tracking-wider">Absensi</th>
                            <th class="px-6 py-4 text-left text-xs font-black text-zinc-400 uppercase tracking-wider">Ditolak</th>
                            <th class="px-6 py-4 text-left text-xs font-black text-zinc-400 uppercase tracking-wider">Rata-rata Nilai</th>
                            <th class="px-6 py-4 text-left text-xs font-black text-zinc-400 uppercase tracking-wider">Status Belajar</th>
                            <th class="px-6 py-4 text-center text-xs font-black text-zinc-400 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800/60">
                        @forelse($monitoringData as $user)
                            <tr class="hover:bg-zinc-50/30 dark:hover:bg-zinc-950/10 transition participant-row">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-350 flex items-center justify-center font-extrabold text-xs uppercase">
                                            {{ strtoupper(substr($user['name'], 0, 2)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-extrabold text-zinc-950 dark:text-zinc-100 text-sm leading-snug search-name">{{ $user['name'] }}</div>
                                            <div class="text-[10px] text-zinc-400 font-bold search-nip">NIP: {{ $user['nip'] ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-black text-zinc-800 dark:text-zinc-200">{{ $user['overall_completion'] }}%</span>
                                        <div class="w-20 bg-zinc-100 dark:bg-zinc-800 rounded-full h-1 overflow-hidden">
                                            <div class="h-1 rounded-full {{ $user['overall_completion'] < 50 ? 'bg-rose-500' : 'bg-emerald-500' }}" style="width: {{ $user['overall_completion'] }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-xs font-bold {{ $user['attendance_percent'] < 80 ? 'text-rose-600 dark:text-rose-400' : 'text-zinc-700 dark:text-zinc-350' }}">
                                        {{ $user['attendance_percent'] }}%
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-xs font-bold {{ $user['rejection_count'] >= 2 ? 'text-rose-600 dark:text-rose-400' : 'text-zinc-700 dark:text-zinc-350' }}">
                                        {{ $user['rejection_count'] }} Tugas
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($user['overall_gpa'] !== null)
                                        <span class="text-xs font-black text-zinc-900 dark:text-zinc-200">{{ $user['overall_gpa'] }}</span>
                                    @else
                                        <span class="text-xs text-zinc-400 italic font-semibold">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($user['status'] === 'deactivated')
                                        <span class="px-2 py-0.5 bg-rose-100 dark:bg-rose-950/20 text-rose-800 dark:text-rose-400 font-black text-[9px] uppercase tracking-wider rounded">
                                            🚫 Dinonaktifkan
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 bg-emerald-100 dark:bg-emerald-950/20 text-emerald-800 dark:text-emerald-400 font-black text-[9px] uppercase tracking-wider rounded">
                                            ✅ Aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('adminprogram.programs.user_report', [$program['id'], $user['id']]) }}" 
                                           class="px-2.5 py-1 bg-zinc-950 hover:bg-zinc-900 text-white text-[9px] font-black uppercase tracking-wider rounded-lg transition-all"
                                           title="Lihat E-Raport">
                                            📄 E-Raport
                                        </a>

                                        @if($user['status'] === 'deactivated')
                                            <form method="POST" action="{{ route('adminprogram.programs.toggle_status', [$program['id'], $user['id']]) }}" class="inline">
                                                @csrf
                                                <button type="submit" 
                                                        class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-[9px] font-black uppercase tracking-wider rounded-lg transition-all"
                                                        onclick="return confirm('Apakah Anda yakin ingin mengaktifkan kembali akses belajar peserta ini?')">
                                                    🔓 Aktifkan
                                                </button>
                                            </form>
                                        @else
                                            <button onclick="openDeactivateModal({{ $user['id'] }}, '{{ addslashes($user['name']) }}')"
                                                    class="px-2.5 py-1 bg-rose-600 hover:bg-rose-700 text-white text-[9px] font-black uppercase tracking-wider rounded-lg shadow-sm hover:shadow transition-all">
                                                🚫 Nonaktifkan
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-zinc-400 italic">
                                    Belum ada peserta terdaftar dalam program ini.
                                </td >
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            @if($monitoringData->hasPages())
                <div class="px-6 py-4 border-t border-zinc-100 dark:border-zinc-800/80 bg-zinc-50/30 dark:bg-zinc-950/10">
                    {{ $monitoringData->links() }}
                </div>
            @endif
        </div>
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
                <label for="reason" class="text-xs text-zinc-500 font-semibold block mb-2">Alasan Penonaktifan:</label>
                <textarea id="reason" name="reason" rows="3" required placeholder="Tuliskan alasan penonaktifan peserta (contoh: Nilai kuis di bawah standar, kehadiran di bawah 80%)..."
                          class="w-full px-4 py-3 bg-white dark:bg-zinc-900 border border-zinc-250 dark:border-zinc-850 text-xs font-semibold rounded-2xl focus:ring-1 focus:ring-rose-500 focus:outline-none transition-all"></textarea>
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
    // Modal control functions
    function openDeactivateModal(userId, name) {
        const programId = "{{ $program['id'] }}";
        const formAction = `{{ url('adminprogram/programs') }}/${programId}/users/${userId}/toggle-status`;
        
        document.getElementById('deactivate-form').setAttribute('action', formAction);
        document.getElementById('deactivate-user-name').innerText = name;
        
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
