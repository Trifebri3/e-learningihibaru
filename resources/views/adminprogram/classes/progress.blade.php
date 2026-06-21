@extends('adminprogram.layouts.app')

@section('title', 'Monitoring Progress: ' . $courseClass->title)

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <!-- HEADER & BACK LINK -->
    <div class="mb-8">
        <a href="{{ route('adminprogram.classes.index') }}" 
           class="inline-flex items-center gap-2 text-sm font-bold text-blue-600 hover:text-blue-800 transition mb-2">
            &larr; Kembali ke Manajemen Kelas
        </a>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Monitoring Progress Peserta</h1>
        <p class="mt-1 text-sm text-slate-500 font-medium">Kelas: <span class="text-slate-800 font-bold">{{ $courseClass->title }}</span> | Tanggal: <span class="font-bold">{{ $courseClass->execution_date->format('d M Y') }}</span></p>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Peserta</h4>
            <p class="text-2xl font-black text-slate-900">{{ $totalParticipants }} Peserta</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-emerald-500">
            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Layak Kelulusan (Lulus)</h4>
            <p class="text-2xl font-black text-emerald-600">{{ $eligibleCount }} <span class="text-xs text-slate-400 font-bold">/ {{ $totalParticipants }}</span></p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm border-l-4 border-l-amber-500">
            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Dalam Proses Belajar</h4>
            <p class="text-2xl font-black text-amber-500">{{ $inProgressCount }} <span class="text-xs text-slate-400 font-bold">/ {{ $totalParticipants }}</span></p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Rata-Rata Modul Dibaca</h4>
            <p class="text-2xl font-black text-blue-600">{{ $avgMaterials }}%</p>
        </div>
    </div>

    <!-- FILTER & SORT PANEL -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 mb-6 shadow-sm">
        <form method="GET" action="{{ request()->url() }}" class="flex flex-col md:flex-row gap-4 items-end justify-between">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 w-full">
                <!-- Search -->
                <div>
                    <label for="search" class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1.5">Cari Peserta</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari nama atau NIP..." 
                           class="w-full px-3 py-2 bg-white border border-slate-200 text-xs font-semibold rounded-xl focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-all">
                </div>

                <!-- Eligibility Filter -->
                <div>
                    <label for="eligibility" class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1.5">Kelayakan Lolos</label>
                    <select name="eligibility" id="eligibility" class="w-full px-3 py-2 bg-white border border-slate-200 text-xs font-semibold focus:ring-1 focus:ring-emerald-500 focus:outline-none rounded-xl transition-all">
                        <option value="">Semua Status</option>
                        <option value="eligible" {{ request('eligibility') === 'eligible' ? 'selected' : '' }}>Layak Lolos</option>
                        <option value="process" {{ request('eligibility') === 'process' ? 'selected' : '' }}>Dalam Proses</option>
                    </select>
                </div>

                <!-- Sorting -->
                <div>
                    <label for="sort_by" class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1.5">Urutkan</label>
                    <select name="sort_by" id="sort_by" class="w-full px-3 py-2 bg-white border border-slate-200 text-xs font-semibold focus:ring-1 focus:ring-emerald-500 focus:outline-none rounded-xl transition-all">
                        <option value="name_asc" {{ request('sort_by') === 'name_asc' ? 'selected' : '' }}>Nama (A-Z)</option>
                        <option value="name_desc" {{ request('sort_by') === 'name_desc' ? 'selected' : '' }}>Nama (Z-A)</option>
                        <option value="materials_desc" {{ request('sort_by') === 'materials_desc' ? 'selected' : '' }}>Bahan Bacaan Tertinggi</option>
                        <option value="materials_asc" {{ request('sort_by') === 'materials_asc' ? 'selected' : '' }}>Bahan Bacaan Terendah</option>
                        <option value="assignments_desc" {{ request('sort_by') === 'assignments_desc' ? 'selected' : '' }}>Tugas Tertinggi</option>
                        <option value="assignments_asc" {{ request('sort_by') === 'assignments_asc' ? 'selected' : '' }}>Tugas Terendah</option>
                        <option value="quizzes_desc" {{ request('sort_by') === 'quizzes_desc' ? 'selected' : '' }}>Kuis Tertinggi</option>
                        <option value="quizzes_asc" {{ request('sort_by') === 'quizzes_asc' ? 'selected' : '' }}>Kuis Terendah</option>
                        <option value="attendance_desc" {{ request('sort_by') === 'attendance_desc' ? 'selected' : '' }}>Kehadiran Tertinggi</option>
                        <option value="attendance_asc" {{ request('sort_by') === 'attendance_asc' ? 'selected' : '' }}>Kehadiran Terendah</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-2 w-full md:w-auto mt-2 md:mt-0">
                <button type="submit" class="w-full md:w-auto px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-md transition-all">
                    Terapkan
                </button>
                <a href="{{ request()->url() }}" class="w-full md:w-auto px-4 py-2.5 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl transition-all text-center flex items-center justify-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- MAIN MONITORING TABLE -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Nama Peserta</th>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Bahan Bacaan</th>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Tugas Praktik</th>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Kuis / Ujian</th>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Kehadiran</th>
                        <th class="px-6 py-4 text-center text-xs font-black text-slate-500 uppercase tracking-wider">Kelayakan Lolos</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @forelse($progressData as $data)
                        <tr class="hover:bg-slate-50/50 transition">
                            
                            <!-- Nama & NIP -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-bold text-slate-900 text-sm">{{ $data['name'] }}</div>
                                <div class="text-[10px] font-bold text-slate-400 mt-0.5">NIP: {{ $data['nip'] ?? '-' }}</div>
                            </td>

                            <!-- Bahan Bacaan -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-emerald-600 h-1.5 rounded-full" style="width: {{ $data['materials_percent'] }}%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-slate-700">{{ $data['materials_read'] }}/{{ $data['materials_total'] }}</span>
                                </div>
                            </td>

                            <!-- Tugas -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ $data['assignments_percent'] }}%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-slate-700">{{ $data['assignments_submitted'] }}/{{ $data['assignments_total'] }}</span>
                                </div>
                            </td>

                            <!-- Kuis -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-purple-600 h-1.5 rounded-full" style="width: {{ $data['quizzes_percent'] }}%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-slate-700">{{ $data['quizzes_passed'] }}/{{ $data['quizzes_total'] }}</span>
                                </div>
                            </td>

                            <!-- Kehadiran -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-teal-600 h-1.5 rounded-full" style="width: {{ $data['attendance_percent'] }}%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-slate-700">{{ $data['attendance_present'] }}/{{ $data['attendance_total'] }}</span>
                                </div>
                            </td>

                            <!-- Kelayakan Lolos -->
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($data['is_eligible'])
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-[10px] font-black uppercase tracking-wider rounded-lg shadow-sm">
                                        🏆 LAYAK LOLOS
                                    </span>
                                @else
                                    <div class="flex flex-col items-center gap-1">
                                        <span class="px-3 py-1 bg-amber-100 text-amber-800 text-[10px] font-black uppercase tracking-wider rounded-lg shadow-sm">
                                            ⏳ DALAM PROSES
                                        </span>
                                        <button onclick="showRequirements('{{ addslashes($data['name']) }}', {{ json_encode($data['missing_requirements']) }})" 
                                                class="text-[9px] font-bold text-slate-400 hover:text-slate-600 underline">
                                            Detail Tunda ({{ count($data['missing_requirements']) }})
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-400 italic">
                                Belum ada peserta terdaftar di program kelas ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        @if($progressData->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $progressData->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Detail Syarat Tertunda Admin -->
<div id="admin-reqs-modal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white dark:bg-zinc-900 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-200 dark:border-zinc-800">
            <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-6 py-4 text-white">
                <h3 class="text-sm font-extrabold uppercase tracking-wider" id="modal-user-name">Syarat Tertunda</h3>
            </div>
            <div class="px-6 py-6 space-y-3">
                <p class="text-xs text-slate-500 font-semibold">Persyaratan yang belum dipenuhi oleh peserta ini:</p>
                <ul class="space-y-2 max-h-60 overflow-y-auto pr-2" id="modal-reqs-list">
                    <!-- Dinamis terisi oleh JS -->
                </ul>
            </div>
            <div class="px-6 py-4 bg-slate-50 dark:bg-zinc-900/50 border-t border-slate-100 dark:border-zinc-800 flex justify-end">
                <button onclick="closeModal()" class="px-5 py-2 bg-slate-900 text-white text-xs font-bold rounded-xl hover:bg-slate-800 transition">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function showRequirements(userName, requirements) {
        document.getElementById('modal-user-name').innerText = 'Syarat Tertunda: ' + userName;
        const listContainer = document.getElementById('modal-reqs-list');
        listContainer.innerHTML = '';
        
        requirements.forEach(req => {
            const li = document.createElement('li');
            li.className = 'flex items-start gap-2 text-xs text-slate-700 font-medium';
            li.innerHTML = '<span class="text-rose-500">❌</span> <span>' + req + '</span>';
            listContainer.appendChild(li);
        });
        
        document.getElementById('admin-reqs-modal').classList.remove('hidden');
    }
    
    function closeModal() {
        document.getElementById('admin-reqs-modal').classList.add('hidden');
    }
</script>
@endsection
