@extends('adminprogram.layouts.app')

@section('title', 'Materi Kelas: ' . $courseClass->title)

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <div class="mb-6">
        <a href="{{ route('adminprogram.classes.index') }}" class="text-sm font-bold text-blue-600 hover:text-blue-800 mb-4 inline-block">&larr; Kembali ke Daftar Kelas</a>
        <div class="flex justify-between items-end">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Kelola Materi / Modul</h1>
                <p class="mt-2 text-sm text-slate-600">Kelas: <span class="font-bold text-blue-600">{{ $courseClass->title }}</span></p>
            </div>
            <a href="{{ route('adminprogram.classes.materials.create', $courseClass->id) }}" class="px-5 py-2.5 bg-slate-900 text-white text-sm font-bold rounded-xl shadow hover:bg-slate-800 transition">
                + Buat Modul Baru
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-md"><p class="text-emerald-700 font-bold text-sm">{{ session('success') }}</p></div>
    @endif
    @if(session('error'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-md"><p class="text-red-700 font-bold text-sm">{{ session('error') }}</p></div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        @forelse($materials as $material)
            <div class="flex items-center justify-between p-6 border-b border-slate-100 hover:bg-slate-50 transition">
                <div class="flex items-center gap-4">
                    <div class="flex items-center justify-center w-12 h-12 bg-blue-100 text-blue-700 font-extrabold rounded-xl text-lg">
                        {{ $material->order_number }}
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">{{ $material->title }}</h3>
                        <p class="text-sm text-slate-500 truncate max-w-md">{{ $material->brief_summary }}</p>
                        <div class="mt-1 flex gap-2">
                            <span class="text-xs font-bold px-2 py-0.5 rounded-md bg-slate-100 text-slate-600">
                                {{ count($material->content_blocks ?? []) }} Blok Konten
                            </span>
                            @if($material->is_mandatory)
                                <span class="text-xs font-bold px-2 py-0.5 rounded-md bg-red-100 text-red-600">Wajib Selesai</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('adminprogram.classes.materials.edit', [$courseClass->id, $material->id]) }}" class="px-3 py-1.5 bg-white border border-slate-300 text-slate-700 font-bold rounded-lg text-sm hover:bg-slate-50 shadow-sm">Edit</a>
                    <form action="{{ route('adminprogram.classes.materials.destroy', [$courseClass->id, $material->id]) }}" method="POST" onsubmit="return confirm('Hapus materi ini? File video/gambar di dalamnya juga akan terhapus.');">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 bg-white border border-red-200 text-red-600 font-bold rounded-lg text-sm hover:bg-red-50 shadow-sm">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-12 text-center">
                <p class="text-slate-500 font-medium">Belum ada materi untuk kelas ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
