@extends('peserta.layouts.app')

@section('title', 'Formulir Presensi: ' . $attendance->title)

@section('content')
<div class="max-w-2xl mx-auto py-8 px-4">
    <div class="mb-6">
        <a href="{{ route('participant.classes.show', $attendance->course_class_id) }}"
           class="text-sm font-bold text-slate-600 hover:text-slate-900 inline-flex items-center gap-1 transition">
            &larr; Kembali ke Kelas
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 p-6 md:p-8 shadow-sm">
        <span class="text-xs bg-emerald-500/10 text-emerald-700 font-extrabold px-3 py-1 rounded-full border border-emerald-500/20 mb-4 inline-block">
             Formulir Presensi
        </span>

        <h1 class="text-2xl font-black text-slate-900 mb-2">{{ $attendance->title }}</h1>
        <p class="text-xs text-slate-500 mb-6">Harap isi jawaban formulir presensi di bawah ini dengan benar.</p>

        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 font-bold p-4 rounded-2xl shadow-sm text-sm">
                ❌ {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 font-bold p-4 rounded-2xl shadow-sm text-sm space-y-1">
                @foreach($errors->all() as $err)
                    <div>❌ {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('participant.attendances.submit', $attendance->id) }}"
              method="POST"
              class="space-y-6">
            @csrf

            @if($attendance->type === 'token')
                <div class="bg-purple-50 p-5 rounded-2xl border border-purple-200 mb-6">
                    <label class="block text-sm font-extrabold text-purple-900 mb-2">
                        🔑 Masukkan Token Kehadiran <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="token"
                           value="{{ old('token') }}"
                           placeholder="Contoh: YOTA2026"
                           class="w-full border border-purple-300 focus:border-purple-500 focus:ring-purple-500 rounded-xl p-3 text-sm font-mono uppercase shadow-sm"
                           required>
                    <p class="text-[10px] text-purple-600 mt-1.5 font-semibold">Tanyakan token rahasia ini kepada pengajar/admin.</p>
                </div>
            @endif

            @foreach(($attendance->form_schema ?? []) as $field)
                @php
                    $fieldId = $field['id'] ?? $loop->index;
                    $oldVal = old("form_responses.{$fieldId}");
                @endphp
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">
                        {{ $field['question'] ?? ($field['label'] ?? '') }}
                    </label>
                    @if(($field['type'] ?? 'text') === 'textarea')
                        <textarea name="form_responses[{{ $fieldId }}]"
                                  class="w-full border border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl p-3 text-sm shadow-sm"
                                  rows="3"
                                  required>{{ $oldVal }}</textarea>
                    @else
                        <input type="text"
                               name="form_responses[{{ $fieldId }}]"
                               value="{{ $oldVal }}"
                               class="w-full border border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl p-3 text-sm shadow-sm"
                               required>
                    @endif
                </div>
            @endforeach

            <div class="pt-4 flex justify-end">
                <button type="submit"
                        class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl shadow-md transition-all text-sm">
                    Kirim Presensi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
