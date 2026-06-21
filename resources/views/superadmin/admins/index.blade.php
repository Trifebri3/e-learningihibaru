@extends('superadmin.layouts.app')

@section('title', 'Manajemen Delegasi Admin - LMS')

@section('content')
<div class="px-4 py-2 sm:px-0 transition-colors duration-300">

    <div class="mb-8">
        <h1 class="text-2xl font-black text-zinc-900 dark:text-zinc-100 tracking-tight uppercase">
            Delegasi Akses Admin
        </h1>
        <div class="w-12 h-1 bg-amber-500 rounded mt-2 mb-3"></div>
        <p class="text-sm text-zinc-500 dark:text-zinc-400">
            Berikan atau cabut hak akses pengelolaan kelas berdasarkan <span class="text-amber-600 dark:text-amber-400 font-bold">ID Program</span> dari Master System.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-amber-500/10 dark:bg-amber-500/5 border-l-4 border-amber-500 p-4 rounded-r-xl shadow-sm">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-amber-500 mr-2.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
                <p class="text-sm text-amber-800 dark:text-amber-300 font-bold">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="mb-6 bg-red-500/10 dark:bg-red-500/5 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
            <div class="flex">
                <svg class="h-5 w-5 text-red-500 mr-2.5 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="text-sm text-red-800 dark:text-red-300 font-bold">{{ session('error') ?? 'Terjadi kesalahan pada input data.' }}</p>
                    @if($errors->any())
                        <ul class="mt-1.5 text-xs text-red-600 dark:text-red-400 list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- PROMOTE & CREATE ADMIN PROGRAM SECTION -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Card 1: Promosi User Biasa -->
        <div class="bg-white dark:bg-zinc-900 rounded-3xl p-6 border border-amber-100/70 dark:border-zinc-800 shadow-sm space-y-4">
            <div>
                <h3 class="text-sm font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-wider">Promosikan User Menjadi Admin</h3>
                <p class="text-[11px] text-zinc-400 dark:text-zinc-500 font-semibold mt-0.5">Pilih dari pengguna terdaftar untuk dijadikan Admin Program</p>
            </div>
            
            <form action="{{ route('superadmin.admins.promote') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="promote_user_id" class="block text-[10px] font-extrabold text-zinc-400 dark:text-zinc-500 uppercase tracking-wider mb-2">Pilih Pengguna</label>
                    <div class="relative">
                        <select name="user_id" id="promote_user_id" required
                                class="block w-full pl-3.5 pr-10 py-3 border border-zinc-250 dark:border-zinc-750 rounded-2xl text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500 transition-all bg-white dark:bg-zinc-950 text-zinc-800 dark:text-zinc-200 appearance-none">
                            <option value="" disabled selected>-- Pilih Pengguna Terdaftar --</option>
                            @forelse($nonAdmins as $u)
                                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }} - {{ $u->role }})</option>
                            @empty
                                <option value="" disabled>Tidak ada pengguna terdaftar yang bisa dipromosikan</option>
                            @endforelse
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-zinc-400 dark:text-zinc-600">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="w-full py-3 bg-amber-400 hover:bg-amber-500 text-zinc-950 text-xs font-black uppercase tracking-wider rounded-2xl transition-all shadow-md active:scale-[0.98]">
                    💼 Jadikan Admin Program
                </button>
            </form>
        </div>

        <!-- Card 2: Buat Admin Baru -->
        <div class="bg-white dark:bg-zinc-900 rounded-3xl p-6 border border-amber-100/70 dark:border-zinc-800 shadow-sm space-y-4">
            <div>
                <h3 class="text-sm font-black text-zinc-800 dark:text-zinc-200 uppercase tracking-wider">Buat Akun Admin Baru</h3>
                <p class="text-[11px] text-zinc-400 dark:text-zinc-500 font-semibold mt-0.5">Daftarkan akun Admin Program baru langsung ke database lokal</p>
            </div>
            
            <form action="{{ route('superadmin.admins.create') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf
                <div class="sm:col-span-2">
                    <label for="create_name" class="block text-[10px] font-extrabold text-zinc-400 dark:text-zinc-555 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" id="create_name" required placeholder="Contoh: Admin Akademik"
                           class="w-full px-4 py-2.5 bg-white dark:bg-zinc-950 border border-zinc-250 dark:border-zinc-750 text-xs font-semibold rounded-xl focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-zinc-800 dark:text-zinc-200">
                </div>
                
                <div>
                    <label for="create_email" class="block text-[10px] font-extrabold text-zinc-400 dark:text-zinc-555 uppercase tracking-wider mb-1.5">Email</label>
                    <input type="email" name="email" id="create_email" required placeholder="admin@domain.com"
                           class="w-full px-4 py-2.5 bg-white dark:bg-zinc-950 border border-zinc-250 dark:border-zinc-750 text-xs font-semibold rounded-xl focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-zinc-800 dark:text-zinc-200">
                </div>
                
                <div>
                    <label for="create_password" class="block text-[10px] font-extrabold text-zinc-400 dark:text-zinc-555 uppercase tracking-wider mb-1.5">Password</label>
                    <input type="password" name="password" id="create_password" required placeholder="Minimal 6 karakter"
                           class="w-full px-4 py-2.5 bg-white dark:bg-zinc-950 border border-zinc-250 dark:border-zinc-750 text-xs font-semibold rounded-xl focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-zinc-800 dark:text-zinc-200">
                </div>
                
                <button type="submit" class="sm:col-span-2 py-3 bg-zinc-900 hover:bg-zinc-855 dark:bg-zinc-800 dark:hover:bg-zinc-750 text-white text-xs font-black uppercase tracking-wider rounded-2xl transition-all shadow-md active:scale-[0.98]">
                    ➕ Tambah Akun Admin
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        @forelse($admins as $admin)
            <div class="bg-white dark:bg-zinc-900 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.02)] dark:shadow-[0_4px_20px_rgba(0,0,0,0.2)] border border-amber-100/70 dark:border-zinc-800/80 overflow-hidden flex flex-col transition-all duration-300 hover:shadow-md hover:border-amber-300 dark:hover:border-zinc-700 group">

                <div class="p-5 border-b border-zinc-100 dark:border-zinc-800/60 flex items-center justify-between gap-4 bg-gradient-to-b from-zinc-50/50 to-transparent dark:from-zinc-900 dark:to-transparent">
                    <div class="flex items-center space-x-4 min-w-0">
                        <div class="h-12 w-12 rounded-xl bg-amber-50 dark:bg-amber-950/30 flex items-center justify-center text-amber-600 dark:text-amber-400 font-black text-lg border border-amber-200/60 dark:border-amber-500/20 shadow-sm transition-transform group-hover:scale-105 duration-300 flex-shrink-0">
                            {{ strtoupper(substr($admin->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-base font-black text-zinc-900 dark:text-zinc-100 leading-snug truncate">{{ $admin->name }}</h3>
                            <p class="text-xs font-medium text-zinc-400 dark:text-zinc-500 truncate mt-0.5">{{ $admin->email }}</p>
                        </div>
                    </div>
                    <form action="{{ route('superadmin.admins.demote', $admin->id) }}" method="POST" class="flex-shrink-0" onsubmit="return confirm('Apakah Anda yakin ingin menghapus hak akses Admin Program dan mengembalikan peran {{ $admin->name }} menjadi User biasa?');">
                        @csrf
                        <button type="submit" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-600 text-rose-650 hover:text-white border border-rose-100 hover:border-rose-600 dark:bg-zinc-950 dark:hover:bg-rose-950/50 dark:text-rose-455 text-[9px] font-black uppercase tracking-wider rounded-xl transition-all shadow-sm">
                            🗑️ Demote
                        </button>
                    </form>
                </div>

                <div class="p-5 bg-zinc-50/50 dark:bg-zinc-950/20 flex-grow">
                    <h4 class="text-[10px] font-bold text-zinc-400 dark:text-zinc-500 uppercase tracking-widest mb-3">
                        Akses Program Terdaftar
                    </h4>

                    <div class="flex flex-wrap gap-2">
                        @forelse($admin->delegatedPrograms as $access)
                            @php
                                $programData = $masterPrograms->firstWhere('id', $access->program_id);
                                $programName = $programData ? $programData['name'] : 'Program ID: ' . $access->program_id;
                            @endphp

                            <span class="inline-flex items-center pl-3 pr-1.5 py-1 rounded-xl text-xs font-bold bg-white dark:bg-zinc-900 text-zinc-700 dark:text-zinc-300 border border-amber-200/70 dark:border-zinc-800 shadow-sm transition-all hover:border-amber-400 dark:hover:border-zinc-600">
                                <span class="truncate max-w-[150px]">{{ $programName }}</span>

                                <form action="{{ route('superadmin.admins.undelegate', $access->id) }}" method="POST" class="ml-2 flex items-center" onsubmit="return confirm('Yakin ingin mencabut hak akses admin ini dari program {{ $programName }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-zinc-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-950/50 rounded-lg p-1 transition-all focus:outline-none" title="Cabut Akses">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </form>
                            </span>
                        @empty
                            <div class="w-full text-center py-3 border-2 border-dashed border-zinc-200 dark:border-zinc-800 rounded-xl bg-white dark:bg-zinc-900/40">
                                <p class="text-xs text-zinc-400 dark:text-zinc-500 italic font-medium">Belum ada delegasi akses.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="p-5 border-t border-zinc-100 dark:border-zinc-800/60 bg-white dark:bg-zinc-900">
                    <form action="{{ route('superadmin.admins.delegate') }}" method="POST" class="flex gap-2.5">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $admin->id }}">

                        <div class="relative flex-grow">
                            <select name="program_id" required
                                class="block w-full pl-3 pr-8 py-2.5 border border-zinc-300 dark:border-zinc-700 rounded-xl text-xs font-bold shadow-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all appearance-none bg-zinc-50 dark:bg-zinc-950 text-zinc-800 dark:text-zinc-200">
                                <option value="" disabled selected>-- Pilih Program Master --</option>
                                @foreach($masterPrograms as $prog)
                                    <option value="{{ $prog['id'] }}">{{ $prog['name'] }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2.5 text-zinc-400 dark:text-zinc-600">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>

                        <button type="submit" class="inline-flex items-center px-3.5 py-2.5 text-xs font-black uppercase tracking-wider rounded-xl shadow-sm text-zinc-900 dark:text-zinc-100 bg-amber-400 hover:bg-amber-500 dark:bg-amber-500 dark:hover:bg-amber-600 transition-all duration-200 transform active:scale-[0.97]">
                            Beri
                        </button>
                    </form>
                </div>

                <div class="p-5 border-t border-zinc-100 dark:border-zinc-800/60 bg-zinc-50/30 dark:bg-zinc-950/10">
                    <form action="{{ route('superadmin.admins.delegate') }}" method="POST" class="flex gap-2.5">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $admin->id }}">

                        <div class="relative flex-grow">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <span class="text-zinc-400 dark:text-zinc-600 text-xs font-black">ID</span>
                            </div>
                            <input type="number" name="program_id" placeholder="Ketik ID Manual (Cth: 4)" required min="1"
                                class="block w-full pl-9 pr-3 py-2.5 border border-zinc-300 dark:border-zinc-700 rounded-xl text-xs font-bold shadow-sm placeholder-zinc-400 dark:placeholder-zinc-600 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-all bg-zinc-50 dark:bg-zinc-950 text-zinc-800 dark:text-zinc-200">
                        </div>

                        <button type="submit" class="inline-flex items-center px-3.5 py-2.5 text-xs font-black uppercase tracking-wider rounded-xl shadow-sm text-white bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-800 dark:hover:bg-zinc-700 transition-all duration-200 transform active:scale-[0.97]">
                            Input
                        </button>
                    </form>
                </div>

            </div>
        @empty
            <div class="col-span-full bg-amber-500/10 dark:bg-amber-500/5 border-l-4 border-amber-500 p-6 rounded-r-2xl shadow-sm">
                <div class="flex items-center">
                    <svg class="h-6 w-6 text-amber-500 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <div>
                        <h3 class="text-sm font-black text-amber-800 dark:text-amber-400 uppercase tracking-wide">Tidak Ada Admin Program</h3>
                        <p class="text-xs text-amber-700 dark:text-zinc-400 mt-1 font-medium">
                            Belum ada pengguna yang memiliki peran <code class="bg-amber-500/20 dark:bg-amber-500/30 px-1.5 py-0.5 rounded font-mono text-[11px] text-amber-900 dark:text-amber-300">admin_program</code> di sistem ini.
                        </p>
                    </div>
                </div>
            </div>
        @endforelse

    </div>
</div>
@endsection
