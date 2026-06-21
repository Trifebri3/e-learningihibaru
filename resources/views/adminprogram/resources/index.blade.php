@extends('adminprogram.layouts.app')
@section('title', 'Resources Kelas: ' . $courseClass->title)

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4">

    <div class="mb-6 flex justify-between items-end">
        <div>
            <a href="{{ route('adminprogram.classes.index') }}" class="text-sm font-bold text-blue-600 hover:text-blue-800 mb-2 inline-block">&larr; Kembali ke Daftar Kelas</a>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Kumpulan Resource Kelas</h1>
            <p class="mt-1 text-sm text-slate-600">Kelas: <strong>{{ $courseClass->title }}</strong></p>
        </div>
        <a href="{{ route('adminprogram.classes.resources.create', $courseClass->id) }}" class="px-5 py-2.5 bg-slate-900 text-white text-sm font-bold rounded-xl shadow hover:bg-slate-800 transition">
            + Tambah Resource (Patch)
        </a>
    </div>

    @if(session('success')) <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 text-emerald-700 font-bold text-sm">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 text-red-700 font-bold text-sm">{{ session('error') }}</div> @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($resources as $resource)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition">
                <div class="p-5 border-b border-slate-100 bg-slate-50 flex justify-between items-start">
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-lg">{{ $resource->title }}</h3>
                        @if($resource->description)
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $resource->description }}</p>
                        @endif
                    </div>
                    <div class="flex gap-1 ml-2">
                        <a href="{{ route('adminprogram.classes.resources.edit', [$courseClass->id, $resource->id]) }}" class="text-blue-600 hover:text-blue-800 bg-blue-50 p-1.5 rounded-md">Edit</a>
                        <form action="{{ route('adminprogram.classes.resources.destroy', [$courseClass->id, $resource->id]) }}" method="POST" onsubmit="return confirm('Hapus seluruh resource ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 bg-red-50 p-1.5 rounded-md">Del</button>
                        </form>
                    </div>
                </div>
                <div class="p-5 flex-1">
                    <ul class="space-y-3">
                        @if(is_array($resource->items))
                            @foreach($resource->items as $item)
                                <li class="flex items-center text-sm">
                                    @if($item['type'] === 'file')
                                        <span class="mr-2 text-rose-500">📄</span>
                                        <a href="{{ asset('storage/'.$item['file_path']) }}" target="_blank" class="text-slate-700 font-bold hover:text-blue-600 truncate flex-1">{{ $item['name'] }}</a>
                                    @else
                                        <span class="mr-2 text-blue-500">🔗</span>
                                        <a href="{{ $item['url'] }}" target="_blank" class="text-slate-700 font-bold hover:text-blue-600 truncate flex-1">{{ $item['name'] }}</a>
                                    @endif
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-slate-500 bg-white rounded-2xl border border-slate-200">
                Belum ada resource yang ditambahkan ke kelas ini.
            </div>
        @endforelse
    </div>
</div>
@endsection
