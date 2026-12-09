@extends('peserta.layouts.app')

@section('title', 'Lengkapi Pendaftaran di Portal Program')

@section('content')
@php
    $masterWebUrl = rtrim((string) config('services.master.web_url', 'https://program.instituthijauindonesia.or.id'), '/');
    $completeUrl = $profileCompletion['complete_url'] ?? ($masterWebUrl . '/dashboard');
    $missingItems = $profileCompletion['missing'] ?? [];
@endphp

<div class="max-w-2xl mx-auto py-8 px-4">
    <div class="bg-white dark:bg-zinc-900 rounded-3xl border-2 border-amber-200 dark:border-amber-900/50 shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-amber-500 to-orange-600 p-6 sm:p-8 text-white">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 text-[11px] font-black uppercase tracking-wider mb-3">
                <span>Akses E-Learning Dibatasi Sementara</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight leading-tight">
                Silakan Lengkapi Pendaftaran di Portal Program
            </h1>
            <p class="text-xs sm:text-sm text-amber-50 mt-2 leading-relaxed">
                Halo <strong>{{ $sessionUser['name'] ?? 'Peserta' }}</strong>, akun Anda sudah berhasil dibuat, namun data pendaftaran di Portal Program belum lengkap sehingga Dashboard E-Learning belum dapat diakses.
            </p>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
            @if(!empty($missingItems))
                <div class="bg-amber-50/70 dark:bg-amber-950/20 border border-amber-200 dark:border-amber-900/40 rounded-2xl p-4 space-y-2.5">
                    <div class="text-xs font-extrabold uppercase tracking-wider text-amber-900 dark:text-amber-300">
                        Data yang Perlu Dilengkapi:
                    </div>
                    <ul class="space-y-1.5">
                        @foreach($missingItems as $item)
                            <li class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-amber-950 dark:text-amber-200">
                                <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ $completeUrl }}"
                   class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-black uppercase tracking-wider shadow-md transition-all">
                    <span>Lengkapi Pendaftaran di Program</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>

                <form action="{{ route('session.sync') }}" method="POST" class="sm:w-auto">
                    @csrf
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl bg-slate-100 hover:bg-slate-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-slate-700 dark:text-zinc-200 text-xs sm:text-sm font-bold transition-all cursor-pointer">
                        Saya Sudah Lengkapi, Cek Ulang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
