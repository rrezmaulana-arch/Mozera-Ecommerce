@extends('layouts.admin')

@section('title', 'Edit Koleksi — MOZÉRA Admin')
@section('page_title', 'Edit Koleksi: ' . $collection->name)
@section('page_subtitle', $collection->products_count . ' produk · kode ' . $collection->code)

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <a href="{{ route('admin.store.series.index') }}" class="inline-flex items-center gap-1.5 text-xs text-neutral-400 hover:text-white">
        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke koleksi
    </a>

    <form method="POST" action="{{ route('admin.store.series.update', $collection->id) }}" enctype="multipart/form-data" class="space-y-5 rounded-3xl border border-neutral-800 bg-neutral-900 p-6 text-xs sm:p-8">
        @csrf @method('PUT')
        @if($errors->any())
            <div class="rounded-xl border border-rose-500/40 bg-rose-950/40 p-3 text-rose-300">@foreach($errors->all() as $err)<p>{{ $err }}</p>@endforeach</div>
        @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-[220px_1fr]">
            <div>
                <label class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Banner</label>
                <label for="banner_file" class="group relative flex aspect-[5/4] cursor-pointer items-center justify-center overflow-hidden rounded-2xl border border-dashed border-neutral-700 bg-[#EAE2D7] hover:border-[#BA805E]">
                    <img id="banner-preview" src="{{ $collection->banner_image }}" alt="" class="{{ $collection->banner_image ? '' : 'hidden' }} h-full w-full object-contain">
                    <span id="banner-placeholder" class="{{ $collection->banner_image ? 'hidden' : '' }} text-[11px] text-neutral-500">Klik untuk unggah</span>
                </label>
                <input type="file" id="banner_file" name="banner_file" accept="image/*" class="sr-only"
                    onchange="if(this.files[0]){const i=document.getElementById('banner-preview');i.src=URL.createObjectURL(this.files[0]);i.classList.remove('hidden');document.getElementById('banner-placeholder').classList.add('hidden');}">
                @if($collection->banner_image)
                    <label class="mt-2 flex items-center gap-2 text-[11px] text-neutral-400"><input type="checkbox" name="remove_banner" value="1" class="rounded border-neutral-700"> Hapus banner</label>
                @endif
            </div>
            <div class="space-y-4">
                <div>
                    <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Nama koleksi *</label>
                    <input type="text" name="name" value="{{ old('name', $collection->name) }}" required class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-white focus:border-[#BA805E] focus:outline-none">
                </div>
                <div>
                    <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-white focus:border-[#BA805E] focus:outline-none">{{ old('description', $collection->description) }}</textarea>
                </div>
                <label class="flex items-center gap-2 text-neutral-300">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked($collection->is_active) class="rounded border-neutral-700 text-[#BA805E] focus:ring-0">
                    Koleksi aktif (tampil di toko)
                </label>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-neutral-800 pt-5">
            <a href="{{ route('admin.store.series.index') }}" class="rounded-xl border border-neutral-700 px-5 py-2.5 font-bold text-neutral-300 hover:bg-neutral-800">Batal</a>
            <button type="submit" class="rounded-xl bg-[#BA805E] px-6 py-2.5 font-bold text-white hover:bg-[#A66747]">Simpan</button>
        </div>
    </form>
</div>
@endsection
