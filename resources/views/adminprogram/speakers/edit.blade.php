@extends('adminprogram.layouts.app')

@section('title', 'Edit Narasumber - Admin Program')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center gap-2">
        <a href="{{ route('adminprogram.speakers.index') }}" class="text-xs font-black text-emerald-600 dark:text-emerald-400 hover:underline uppercase tracking-wider">&larr; Kembali ke List</a>
    </div>

    <!-- Title -->
    <div>
        <h1 class="text-2xl font-black text-zinc-900 dark:text-zinc-100 uppercase tracking-tight">Edit Narasumber</h1>
        <p class="text-xs text-zinc-500 dark:text-zinc-400 font-medium">Perbarui informasi untuk narasumber <b>{{ $speaker->name }}</b>.</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm p-6 md:p-8">
        <form action="{{ route('adminprogram.speakers.update', $speaker->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Name Input -->
            <div class="space-y-1.5">
                <label for="name" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Nama Narasumber <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" required placeholder="Contoh: Dr. John Doe, M.Sc." value="{{ old('name', $speaker->name) }}"
                       class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-855 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all text-zinc-800 dark:text-zinc-200">
                @error('name')
                    <span class="text-[10px] font-bold text-rose-600">{{ $message }}</span>
                @enderror
            </div>

            <!-- Profile Photo Input -->
            <div class="space-y-3">
                <label for="photo" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400 block">Foto Profil</label>
                @if($speaker->photo_path)
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-full overflow-hidden border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-850">
                            <img src="{{ asset('storage/' . $speaker->photo_path) }}" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <span class="text-xs text-zinc-500 dark:text-zinc-400 block font-semibold">Ganti Foto Profil</span>
                            <span class="text-[10px] text-zinc-400 block">Upload foto baru di bawah jika ingin mengubah foto profil saat ini.</span>
                        </div>
                    </div>
                @endif
                <input type="file" name="photo" id="photo" accept="image/*"
                       class="w-full px-3 py-2 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-855 focus:border-emerald-500 rounded-2xl text-sm transition-all text-zinc-500 dark:text-zinc-400 file:mr-4 file:py-1.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-emerald-50 dark:file:bg-emerald-950/30 file:text-emerald-700 dark:file:text-emerald-450 cursor-pointer">
                <p class="text-[10px] text-zinc-400 font-medium">Format JPG/PNG. Maksimal 2MB. Foto akan ditampilkan berbentuk bulat di portal peserta.</p>
                @error('photo')
                    <span class="text-[10px] font-bold text-rose-600">{{ $message }}</span>
                @enderror
            </div>

            <!-- Bio Input -->
            <div class="space-y-1.5">
                <label for="bio" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Biografi / Deskripsi Singkat</label>
                <textarea name="bio" id="bio" rows="4" placeholder="Tulis latar belakang keahlian atau pekerjaan singkat mengenai narasumber..."
                          class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-855 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all text-zinc-800 dark:text-zinc-200">{{ old('bio', $speaker->bio) }}</textarea>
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
                        <input type="text" name="social[instagram]" id="instagram" placeholder="Cth: @johndoe" value="{{ old('social.instagram', $speaker->social_media['instagram'] ?? '') }}"
                               class="w-full px-4 py-3 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all text-zinc-800 dark:text-zinc-200">
                        @error('social.instagram')
                            <span class="text-[10px] font-bold text-rose-600">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label for="linkedin" class="text-[10px] font-black uppercase tracking-wider text-zinc-450 dark:text-zinc-400">Link LinkedIn (Opsional)</label>
                        <input type="url" name="social[linkedin]" id="linkedin" placeholder="https://linkedin.com/in/username" value="{{ old('social.linkedin', $speaker->social_media['linkedin'] ?? '') }}"
                               class="w-full px-4 py-3 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 focus:border-emerald-500 rounded-2xl text-sm font-semibold transition-all text-zinc-800 dark:text-zinc-200">
                        @error('social.linkedin')
                            <span class="text-[10px] font-bold text-rose-600">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('adminprogram.speakers.index') }}" 
                   class="px-5 py-3 bg-zinc-150 hover:bg-zinc-200 dark:bg-zinc-805 dark:hover:bg-zinc-800 text-zinc-700 dark:text-zinc-300 text-xs font-black uppercase tracking-wider rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
