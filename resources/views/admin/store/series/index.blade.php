@extends('layouts.admin')

@section('title', 'Koleksi & Banner — MOZÉRA Admin')
@section('page_title', 'Koleksi & Banner')
@section('page_subtitle', 'Seri koleksi untuk bagian “Shop by Collection” di beranda dan filter katalog')

@section('content')
<div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-12">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:col-span-8">
        @forelse($series as $collection)
            <article class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-900 {{ $collection->is_active ? '' : 'opacity-60' }}">
                <div class="relative aspect-[5/3] bg-[#EAE2D7]">
                    @if($collection->banner_image)
                        <img src="{{ $collection->banner_image }}" alt="{{ $collection->name }}" loading="lazy" class="h-full w-full object-contain">
                    @else
                        <div class="grid h-full place-items-center text-[11px] text-neutral-500">Belum ada banner</div>
                    @endif
                    <span class="absolute left-3 top-3">
                        <x-admin.status-pill :tone="$collection->is_active ? 'success' : 'neutral'" :label="$collection->is_active ? 'Aktif' : 'Nonaktif'" />
                    </span>
                </div>
                <div class="flex items-start justify-between gap-3 p-4">
                    <div class="min-w-0">
                        <h3 class="truncate text-sm font-bold text-white">{{ $collection->name }}</h3>
                        <p class="mt-0.5 text-[11px] text-neutral-500"><span class="font-mono">{{ $collection->code }}</span> · {{ $collection->products_count }} produk</p>
                        @if($collection->description)<p class="mt-1.5 line-clamp-2 text-[11px] text-neutral-400">{{ $collection->description }}</p>@endif
                    </div>
                    <a href="{{ route('admin.store.series.edit', $collection->id) }}" class="shrink-0 rounded-lg border border-neutral-700 px-3 py-1.5 text-xs font-semibold text-neutral-200 hover:bg-neutral-800">Edit</a>
                </div>
            </article>
        @empty
            <p class="col-span-full rounded-2xl border border-dashed border-neutral-700 p-8 text-center text-xs text-neutral-400">Belum ada koleksi.</p>
        @endforelse
    </div>

    <form method="POST" action="{{ route('admin.store.series.store') }}" enctype="multipart/form-data" class="space-y-4 rounded-2xl border border-neutral-800 bg-neutral-900 p-6 text-xs xl:col-span-4">
        @csrf
        <div class="border-b border-neutral-800 pb-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-white">Koleksi baru</h3>
            <p class="mt-0.5 text-[11px] text-neutral-400">Muncul di beranda bila memiliki produk aktif.</p>
        </div>
        @if($errors->any())
            <div class="rounded-xl border border-rose-500/40 bg-rose-950/40 p-3 text-rose-300">@foreach($errors->all() as $err)<p>{{ $err }}</p>@endforeach</div>
        @endif
        <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Nama koleksi *</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="RAYA Edit 2027" class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-white focus:border-[#BA805E] focus:outline-none">
        </div>
        <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Kode (untuk URL)</label>
            <input type="text" name="code" value="{{ old('code') }}" placeholder="Otomatis dari nama" class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 font-mono uppercase text-white focus:border-[#BA805E] focus:outline-none">
        </div>
        <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Deskripsi</label>
            <textarea name="description" rows="2" class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-white focus:border-[#BA805E] focus:outline-none">{{ old('description') }}</textarea>
        </div>
        <div>
            <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Banner</label>
            <input type="file" name="banner_file" accept="image/*" class="block w-full text-[11px] text-neutral-400 file:mr-3 file:rounded-full file:border-0 file:bg-neutral-800 file:px-4 file:py-2 file:text-[11px] file:font-semibold file:text-white hover:file:bg-neutral-700">
        </div>
        <button type="submit" class="w-full rounded-xl bg-[#BA805E] py-3 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#A66747]">Simpan koleksi</button>
    </form>
</div>
@endsection
