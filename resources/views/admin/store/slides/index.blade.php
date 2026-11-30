@extends('layouts.admin')

@section('title', 'Banner Hero & Iklan — MOZÉRA Admin')
@section('page_title', 'Banner Hero & Kampanye Iklan')
@section('page_subtitle', 'Kelola slide iklan, video kampanye, atau promo di bagian paling atas beranda')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="max-w-2xl text-xs leading-relaxed text-neutral-400">
            Slide yang aktif akan ditampilkan bergantian di Hero Beranda lengkap dengan tombol geser kiri/kanan. Mendukung gambar banner landscape 16:9, foto model cutout transparan, maupun video MP4/WEBM.
        </p>
        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('shop.home') }}" target="_blank" class="rounded-xl border border-neutral-700 px-4 py-2.5 text-xs font-semibold text-neutral-300 hover:bg-neutral-800">Lihat Beranda ↗</a>
            <a href="{{ route('admin.store.slides.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#BA805E] px-4 py-2.5 text-xs font-bold text-white hover:bg-[#A66747]">
                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Slide Iklan
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        @forelse($slides as $slide)
            <article class="flex flex-col overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-900 {{ $slide->is_active ? '' : 'opacity-60' }}">
                <div class="relative aspect-[16/9] bg-[#1A1614] flex items-end justify-center overflow-hidden">
                    @if($slide->media_type === 'video')
                        <video src="{{ $slide->media_path }}" muted loop playsinline class="h-full w-full object-cover"></video>
                    @else
                        <img src="{{ $slide->media_path }}" alt="{{ $slide->title }}" class="h-full w-full {{ $slide->display_mode === 'contain' ? 'object-contain pt-3' : 'object-cover' }}">
                    @endif
                    <span class="absolute left-3 top-3">
                        <x-admin.status-pill :tone="$slide->is_active ? 'success' : 'neutral'" :label="$slide->is_active ? 'Aktif' : 'Nonaktif'" />
                    </span>
                    <span class="absolute right-3 top-3 rounded-full bg-black/70 px-2.5 py-0.5 font-mono text-[10px] text-white">#{{ $slide->sort_order }}</span>
                </div>
                <div class="flex flex-1 flex-col gap-3 p-4">
                    <div>
                        @if($slide->eyebrow)<p class="text-[10px] font-bold uppercase tracking-wider text-[#DCC3AD]">{{ $slide->eyebrow }}</p>@endif
                        <h3 class="mt-0.5 text-sm font-bold text-white line-clamp-2">{{ $slide->title }}</h3>
                        @if($slide->subtitle)<p class="mt-1 text-[11px] text-neutral-400 line-clamp-2">{{ $slide->subtitle }}</p>@endif
                    </div>
                    <div class="mt-auto flex items-center gap-2 pt-2 text-xs">
                        <a href="{{ route('admin.store.slides.edit', $slide->id) }}" class="flex-1 rounded-lg border border-neutral-700 py-2 text-center font-semibold text-neutral-200 hover:bg-neutral-800">Edit</a>
                        <form method="POST" action="{{ route('admin.store.slides.toggle', $slide->id) }}" class="flex-1">
                            @csrf @method('PATCH')
                            <button class="w-full rounded-lg border border-neutral-700 py-2 font-semibold text-neutral-300 hover:bg-neutral-800">{{ $slide->is_active ? 'Sembunyikan' : 'Tampilkan' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.store.slides.destroy', $slide->id) }}" onsubmit="return confirm('Hapus slide ini?')">
                            @csrf @method('DELETE')
                            <button class="rounded-lg border border-rose-900/60 px-3 py-2 text-rose-300 hover:bg-rose-950/50" aria-label="Hapus">&times;</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <p class="col-span-full rounded-2xl border border-dashed border-neutral-700 p-10 text-center text-xs text-neutral-400">Belum ada slide hero.</p>
        @endforelse
    </div>
</div>
@endsection
