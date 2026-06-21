@extends('adminprogram.layouts.app')

@section('title', 'Tambah Anggota Panitia Baru - Admin Program')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center gap-2">
        <a href="{{ route('adminprogram.committees.index') }}" class="text-xs font-black text-emerald-600 dark:text-emerald-400 hover:underline uppercase tracking-wider">&larr; Kembali ke List</a>
    </div>

    <!-- Title -->
    <div>
        <h1 class="text-2xl font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight">Tambah Panitia</h1>
        <p class="text-xs text-zinc-500 dark:text-zinc-400 font-medium">Buat profil anggota panitia baru untuk dimasukkan ke program terkait.</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm p-6 md:p-8">
        <form action="{{ route('adminprogram.committees.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Program Selection -->
            <div class="space-y-1.5">
                <label for="program_id" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Pilih Program <span class="text-red-500">*</span></label>
                <select name="program_id" id="program_id" required
                        class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-850 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all text-zinc-800 dark:text-zinc-200">
                    <option value="" disabled selected>-- Pilih Program Pembelajaran --</option>
                    @foreach($programs as $prog)
                        <option value="{{ $prog['id'] }}" {{ old('program_id') == $prog['id'] ? 'selected' : '' }}>
                            {{ $prog['name'] ?? $prog['program_name'] ?? 'Program #' . $prog['id'] }}
                        </option>
                    @endforeach
                </select>
                @error('program_id')
                    <span class="text-[10px] font-bold text-rose-600">{{ $message }}</span>
                @enderror
            </div>

            <!-- Name Input -->
            <div class="space-y-1.5">
                <label for="name" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" required placeholder="Contoh: Budi Santoso" value="{{ old('name') }}"
                       class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-850 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all text-zinc-800 dark:text-zinc-200">
                @error('name')
                    <span class="text-[10px] font-bold text-rose-600">{{ $message }}</span>
                @enderror
            </div>

            <!-- Role Input -->
            <div class="space-y-1.5">
                <label for="role" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Jabatan / Peran <span class="text-red-500">*</span></label>
                <input type="text" name="role" id="role" required placeholder="Contoh: Ex Officio / Ketua Panitia / Divisi Acara" value="{{ old('role') }}"
                       class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-850 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all text-zinc-800 dark:text-zinc-200">
                <p class="text-[10px] text-zinc-400 font-medium">Bebas diisi sesuai struktur kepanitiaan Anda.</p>
                @error('role')
                    <span class="text-[10px] font-bold text-rose-600">{{ $message }}</span>
                @enderror
            </div>

            <!-- Profile Photo Input -->
            <div class="space-y-1.5">
                <label for="photo" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Foto Anggota</label>
                <input type="file" name="photo" id="photo" accept="image/*"
                       class="w-full px-3 py-2 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-850 focus:border-emerald-500 rounded-2xl text-sm transition-all text-zinc-500 dark:text-zinc-400 file:mr-4 file:py-1.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-emerald-50 dark:file:bg-emerald-950/30 file:text-emerald-700 dark:file:text-emerald-450 cursor-pointer">
                <p class="text-[10px] text-zinc-400 font-medium">Format JPG/PNG. Maksimal 2MB. Foto akan ditampilkan berbentuk bulat di portal.</p>
                @error('photo')
                    <span class="text-[10px] font-bold text-rose-600">{{ $message }}</span>
                @enderror
            </div>

            <!-- Bio Input -->
            <div class="space-y-1.5">
                <label for="bio" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Biodata Singkat</label>
                <textarea name="bio" id="bio" rows="4" placeholder="Tulis biografi singkat anggota panitia ini..."
                          class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-850 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all text-zinc-800 dark:text-zinc-200">{{ old('bio') }}</textarea>
                @error('bio')
                    <span class="text-[10px] font-bold text-rose-600">{{ $message }}</span>
                @enderror
            </div>

            <!-- Social Media Section -->
            <div class="bg-zinc-50/50 dark:bg-zinc-950/20 p-5 rounded-2xl border border-zinc-150 dark:border-zinc-850 space-y-4">
                <h3 class="text-xs font-black uppercase tracking-wider text-zinc-800 dark:text-zinc-250">Tautan Media Sosial</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="instagram" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Username Instagram (Opsional)</label>
                        <input type="text" name="social[instagram]" id="instagram" placeholder="Cth: @username" value="{{ old('social.instagram') }}"
                               class="w-full px-4 py-3 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all text-zinc-800 dark:text-zinc-200">
                        @error('social.instagram')
                            <span class="text-[10px] font-bold text-rose-600">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label for="linkedin" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Link LinkedIn (Opsional)</label>
                        <input type="url" name="social[linkedin]" id="linkedin" placeholder="https://linkedin.com/in/username" value="{{ old('social.linkedin') }}"
                               class="w-full px-4 py-3 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all text-zinc-800 dark:text-zinc-200">
                        @error('social.linkedin')
                            <span class="text-[10px] font-bold text-rose-600">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('adminprogram.committees.index') }}" 
                   class="px-5 py-3 bg-zinc-150 hover:bg-zinc-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300 text-xs font-black uppercase tracking-wider rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                    Simpan Anggota
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
