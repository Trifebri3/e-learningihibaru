@extends('adminprogram.layouts.app')
@section('title', 'Edit Resource')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">

    <div class="mb-6">
        <a href="{{ route('adminprogram.classes.resources.index', $courseClass->id) }}" class="text-sm font-bold text-blue-600 hover:text-blue-800">&larr; Batal & Kembali</a>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-2">Edit Bundle Resource</h1>
    </div>

    @if ($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 p-4 rounded-xl text-sm text-red-700">
            <ul class="list-disc list-inside">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('adminprogram.classes.resources.update', [$courseClass->id, $resource->id]) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-4">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Judul Patch / Kumpulan <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ $resource->title }}" required class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Deskripsi Singkat (Opsional)</label>
                <textarea name="description" rows="2" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">{{ $resource->description }}</textarea>
            </div>
        </div>

        <div class="bg-teal-50 p-6 rounded-2xl border border-teal-200">
            <h2 class="text-lg font-bold text-teal-900 mb-4">Daftar File & Link (Isi Bundle)</h2>

            <div id="items-container" class="space-y-3 mb-4">
                @if(is_array($resource->items))
                    @foreach($resource->items as $index => $item)
                        <div class="bg-white p-3 border border-teal-200 rounded-lg shadow-sm relative group flex flex-col md:flex-row gap-3">
                            <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item['id'] }}">
                            <input type="hidden" name="items[{{ $index }}][type]" value="{{ $item['type'] }}">
                            <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold text-xs p-1">X</button>

                            <div class="w-full md:w-1/3">
                                <label class="text-[10px] font-bold text-slate-500">Nama {{ $item['type'] === 'file' ? 'Dokumen' : 'Tautan' }}</label>
                                <input type="text" name="items[{{ $index }}][name]" value="{{ $item['name'] }}" required class="w-full px-2 py-1.5 border border-slate-300 rounded text-xs focus:ring-teal-500">
                            </div>

                            <div class="w-full md:w-2/3 pr-6">
                                @if($item['type'] === 'file')
                                    <input type="hidden" name="items[{{ $index }}][old_file_path]" value="{{ $item['file_path'] }}">
                                    <label class="text-[10px] font-bold text-slate-500">Timpa File (Abaikan jika tidak ingin ganti file lama)</label>
                                    <input type="file" name="items[{{ $index }}][file]" class="w-full px-2 py-1 border border-slate-300 rounded text-xs">
                                    <div class="text-[10px] text-blue-600 mt-1"><a href="{{ asset('storage/'.$item['file_path']) }}" target="_blank">Lihat file saat ini</a></div>
                                @else
                                    <label class="text-[10px] font-bold text-slate-500">URL / Link Tujuan</label>
                                    <input type="url" name="items[{{ $index }}][url]" value="{{ $item['url'] }}" required class="w-full px-2 py-1.5 border border-slate-300 rounded text-xs focus:ring-teal-500">
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="flex gap-2 justify-center bg-white p-3 border border-teal-200 rounded-lg">
                <button type="button" onclick="addItem('file')" class="px-3 py-1.5 bg-rose-50 text-rose-700 text-xs font-bold rounded-lg border border-rose-200">+ Tambah Dokumen (Upload)</button>
                <button type="button" onclick="addItem('link')" class="px-3 py-1.5 bg-blue-50 text-blue-700 text-xs font-bold rounded-lg border border-blue-200">+ Tambah Tautan (Link Web)</button>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-bold rounded-xl shadow hover:bg-blue-700">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script>
    let iIndex = {{ is_array($resource->items) ? count($resource->items) : 0 }};
    function addItem(type) {
        const container = document.getElementById('items-container');
        let html = `
            <div class="bg-white p-3 border border-teal-200 rounded-lg shadow-sm relative group flex flex-col md:flex-row gap-3">
                <input type="hidden" name="items[${iIndex}][type]" value="${type}">
                <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-500 font-bold text-xs p-1">X</button>

                <div class="w-full md:w-1/3">
                    <label class="text-[10px] font-bold text-slate-500">Nama ${type === 'file' ? 'Dokumen' : 'Tautan'} (Baru)</label>
                    <input type="text" name="items[${iIndex}][name]" required placeholder="Cth: ${type === 'file' ? 'Slide PDF' : 'Link Figma'}" class="w-full px-2 py-1.5 border border-slate-300 rounded text-xs focus:ring-teal-500">
                </div>

                <div class="w-full md:w-2/3 pr-6">
                    <label class="text-[10px] font-bold text-slate-500">${type === 'file' ? 'Pilih File (PDF/Doc/Img)' : 'URL / Link Tujuan'}</label>
                    ${type === 'file'
                        ? `<input type="file" name="items[${iIndex}][file]" required class="w-full px-2 py-1 border border-slate-300 rounded text-xs">`
                        : `<input type="url" name="items[${iIndex}][url]" required placeholder="https://..." class="w-full px-2 py-1.5 border border-slate-300 rounded text-xs focus:ring-teal-500">`
                    }
                </div>
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
        iIndex++;
    }
</script>
@endsection
