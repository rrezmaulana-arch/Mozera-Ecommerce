@extends('layouts.admin')

@php $editing = $slide->exists; @endphp
@section('title', ($editing ? 'Edit Slide Hero' : 'Tambah Slide Hero') . ' — MOZÉRA Admin')
@section('page_title', $editing ? 'Edit Slide Hero' : 'Tambah Slide Hero / Iklan')
@section('page_subtitle', 'Banner iklan atau video kampanye di bagian paling atas beranda')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <a href="{{ route('admin.store.slides.index') }}" class="inline-flex items-center gap-1.5 text-xs text-neutral-400 hover:text-white">
        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke daftar slide
    </a>

    <form method="POST" action="{{ $editing ? route('admin.store.slides.update', $slide->id) : route('admin.store.slides.store') }}" enctype="multipart/form-data"
        class="space-y-5 rounded-3xl border border-neutral-800 bg-neutral-900 p-6 text-xs sm:p-8">
        @csrf
        @if($editing) @method('PUT') @endif

        @if($errors->any())
            <div class="rounded-2xl border border-rose-500/40 bg-rose-950/40 p-4 text-rose-300">
                <ul class="list-disc pl-5">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Label Atas (Eyebrow)</label>
                <input type="text" name="eyebrow" value="{{ old('eyebrow', $slide->eyebrow) }}" placeholder="Campaign 2026 / Promo Spesial" class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-white focus:border-[#BA805E] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Mode Tampilan Media</label>
                <select name="display_mode" class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-white focus:border-[#BA805E] focus:outline-none">
                    <option value="cover" @selected(old('display_mode', $slide->display_mode) === 'cover')>Banner Penuh 16:9 / Video (Cover)</option>
                    <option value="contain" @selected(old('display_mode', $slide->display_mode) === 'contain')>Foto Model Cutout di Kanan (Contain)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Judul Utama *</label>
            <input type="text" name="title" value="{{ old('title', $slide->title) }}" required placeholder="Modest Silhouettes, Crafted for Movement." class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-white focus:border-[#BA805E] focus:outline-none">
        </div>

        <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Deskripsi Singkat</label>
            <textarea name="subtitle" rows="2" class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-white focus:border-[#BA805E] focus:outline-none">{{ old('subtitle', $slide->subtitle) }}</textarea>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Teks Tombol Utama *</label>
                <input type="text" name="cta_label" value="{{ old('cta_label', $slide->cta_label) }}" required class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-white focus:border-[#BA805E] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">URL Tujuan Tombol *</label>
                <input type="text" name="cta_url" value="{{ old('cta_url', $slide->cta_url) }}" required placeholder="/collections" class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-white focus:border-[#BA805E] focus:outline-none">
            </div>
        </div>

        <div class="space-y-2 border-t border-neutral-800 pt-4">
            <label class="block text-[10px] font-bold uppercase tracking-wider text-[#BA805E]">Unggah Gambar Banner atau Video MP4 (maks 20 MB)</label>
            <input type="file" name="media_file" accept="image/*,video/mp4,video/webm" class="block w-full text-[11px] text-neutral-400 file:mr-3 file:rounded-full file:border-0 file:bg-neutral-800 file:px-4 file:py-2 file:text-[11px] file:font-semibold file:text-white hover:file:bg-neutral-700">
            <input type="text" name="media_path" value="{{ old('media_path', $slide->media_path) }}" placeholder="Atau isi path/URL media yang sudah ada (/images/... atau https://...)" class="w-full rounded-xl border border-neutral-800 bg-neutral-950 px-3.5 py-2 text-neutral-300 focus:border-[#BA805E] focus:outline-none">
        </div>

        <div class="flex flex-wrap items-center gap-6 border-t border-neutral-800 pt-4">
            <div class="flex items-center gap-2">
                <label class="text-[10px] font-bold uppercase tracking-wider text-neutral-400">Urutan</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $slide->sort_order) }}" min="0" class="w-24 rounded-lg border border-neutral-700 bg-neutral-950 px-2.5 py-1.5 text-center text-white">
            </div>
            <label class="flex cursor-pointer items-center gap-2 text-neutral-300">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $slide->is_active)) class="rounded border-neutral-700 text-[#BA805E] focus:ring-0">
                Tampilkan di Hero Beranda
            </label>
        </div>

        <div class="flex justify-end gap-3 border-t border-neutral-800 pt-4">
            <a href="{{ route('admin.store.slides.index') }}" class="rounded-xl border border-neutral-700 px-5 py-2.5 font-bold text-neutral-300 hover:bg-neutral-800">Batal</a>
            <button type="submit" class="rounded-xl bg-[#BA805E] px-6 py-2.5 font-bold text-white hover:bg-[#A66747]">{{ $editing ? 'Simpan Perubahan' : 'Simpan Slide' }}</button>
        </div>
    </form>
</div>
@endsection
