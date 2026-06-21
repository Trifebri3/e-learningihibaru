@extends('adminprogram.layouts.app')
@section('title', 'Resources Program - Admin Program')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <!-- HEADER & BACK BUTTON -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <a href="{{ route('adminprogram.dashboard') }}" 
               class="inline-flex items-center text-xs font-extrabold text-emerald-600 dark:text-emerald-450 bg-emerald-50 dark:bg-emerald-950/30 px-3 py-2 rounded-xl border border-emerald-100 dark:border-emerald-900/30 hover:bg-emerald-100 dark:hover:bg-emerald-950/60 transition-all mb-3">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali ke Dashboard
            </a>
            <h1 class="text-3xl font-black text-zinc-900 dark:text-zinc-100 tracking-tight">Kumpulan Resource Program</h1>
            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">
                Program: <span class="font-extrabold text-emerald-600 dark:text-emerald-400 uppercase">{{ $program['name'] ?? $program['program_name'] ?? '' }}</span>
            </p>
        </div>
        <div>
            <a href="{{ route('adminprogram.programs.resources.create', $program['id']) }}" 
               class="inline-flex items-center justify-center px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-700 dark:hover:bg-emerald-600 text-white text-sm font-bold rounded-xl shadow-md shadow-emerald-600/10 transition-all duration-200 transform active:scale-[0.98]">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Resource Program
            </a>
        </div>
    </div>

    <!-- NOTIFIKASI SYSTEM -->
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 dark:bg-emerald-950/20 border-l-4 border-emerald-500 p-4 rounded-r-xl shadow-sm">
            <p class="text-sm text-emerald-700 dark:text-emerald-400 font-bold">{{ session('success') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 bg-red-50 dark:bg-red-950/20 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
            <p class="text-sm text-red-700 dark:text-red-400 font-bold">{{ session('error') }}</p>
        </div>
    @endif

    <!-- GRID PROGRAM RESOURCES -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($resources as $resource)
            <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200/60 dark:border-zinc-800/80 shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md hover:border-emerald-500/50 transition-all duration-300 group">
                
                <!-- HEADER CARD -->
                <div class="p-5 border-b border-zinc-100 dark:border-zinc-800/60 bg-zinc-50/50 dark:bg-zinc-950/20 flex justify-between items-start gap-3">
                    <div class="min-w-0 flex-1">
                        <h3 class="font-black text-zinc-900 dark:text-zinc-100 text-base leading-snug group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors uppercase truncate">
                            {{ $resource->title }}
                        </h3>
                        @if($resource->description)
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1 leading-relaxed line-clamp-2">
                                {{ $resource->description }}
                            </p>
                        @endif
                    </div>
                    
                    <!-- ACTIONS BUTTON -->
                    <div class="flex gap-1.5 flex-shrink-0">
                        <a href="{{ route('adminprogram.programs.resources.edit', [$program['id'], $resource->id]) }}" 
                           class="inline-flex items-center justify-center p-1.5 bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 border border-blue-100 dark:border-blue-900/30 hover:bg-blue-600 dark:hover:bg-blue-500 hover:text-white rounded-lg text-xs font-bold transition-all"
                           title="Edit Resource">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <form action="{{ route('adminprogram.programs.resources.destroy', [$program['id'], $resource->id]) }}" 
                              method="POST" 
                              class="inline-block" 
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus seluruh kumpulan resource program ini beserta filenya?');">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" 
                                    class="inline-flex items-center justify-center p-1.5 bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-450 border border-rose-100 dark:border-rose-900/30 hover:bg-rose-600 dark:hover:bg-rose-500 hover:text-white rounded-lg text-xs font-bold transition-all"
                                    title="Hapus Resource">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- CONTENT LIST -->
                <div class="p-5 flex-1">
                    <ul class="space-y-2.5">
                        @if(is_array($resource->items))
                            @foreach($resource->items as $item)
                                <li class="flex items-center p-2 rounded-xl bg-zinc-55 dark:bg-zinc-950/40 border border-zinc-150/60 dark:border-zinc-800/60 hover:bg-zinc-100 dark:hover:bg-zinc-800/35 transition duration-150">
                                    @if($item['type'] === 'file')
                                        <div class="w-7 h-7 rounded-lg bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 flex items-center justify-center text-xs font-black flex-shrink-0 mr-2.5">
                                            📄
                                        </div>
                                        <a href="{{ asset('storage/'.$item['file_path']) }}" 
                                           target="_blank" 
                                           class="text-xs font-bold text-zinc-700 dark:text-zinc-300 hover:text-emerald-600 dark:hover:text-emerald-400 truncate flex-1">
                                            {{ $item['name'] }}
                                        </a>
                                    @else
                                        <div class="w-7 h-7 rounded-lg bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xs font-black flex-shrink-0 mr-2.5">
                                            🔗
                                        </div>
                                        <a href="{{ $item['url'] }}" 
                                           target="_blank" 
                                           class="text-xs font-bold text-zinc-700 dark:text-zinc-300 hover:text-emerald-600 dark:hover:text-emerald-400 truncate flex-1">
                                            {{ $item['name'] }}
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>

            </div>
        @empty
            <div class="col-span-full py-16 text-center border-2 border-dashed border-zinc-200 dark:border-zinc-800 rounded-3xl">
                <div class="w-12 h-12 rounded-xl bg-zinc-50 dark:bg-zinc-850 flex items-center justify-center mx-auto mb-3 text-lg">
                    📁
                </div>
                <p class="text-zinc-400 dark:text-zinc-500 font-bold italic">Belum ada resource program yang ditambahkan.</p>
            </div>
        @endforelse
    </div>

</div>
@endsection
