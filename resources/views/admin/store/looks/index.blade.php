@extends('layouts.admin')

@section('title', 'Tampilan Beranda — MOZÉRA Admin')
@section('page_title', 'Tampilan Beranda · Try The Look')
@section('page_subtitle', 'Atur model runway di beranda: foto depan, samping, belakang dan produk yang ditautkan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="max-w-2xl text-xs leading-relaxed text-neutral-400">
            Urutan tampil mengikuti angka <strong class="text-neutral-200">Urutan</strong> (kecil tampil lebih dulu). Look yang disembunyikan tidak muncul di toko.
            Gunakan foto <em>cutout</em> PNG/WEBP berlatar transparan agar menyatu dengan panggung runway.
        </p>
        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('shop.home') }}#try-the-look" target="_blank" class="rounded-xl border border-neutral-700 px-4 py-2.5 text-xs font-semibold text-neutral-300 hover:bg-neutral-800">Pratinjau beranda ↗</a>
            <a href="{{ route('admin.store.looks.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#BA805E] px-4 py-2.5 text-xs font-bold text-white hover:bg-[#A66747]">
                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Look
            </a>
        </div>
    </div>

    @if($looks->isEmpty())
        <div class="rounded-3xl border border-dashed border-neutral-700 bg-neutral-900 p-10 text-center">
            <p class="text-sm font-semibold text-white">Belum ada look di beranda</p>
            <p class="mt-1 text-xs text-neutral-400">Tambahkan look pertama agar bagian “Try The Look” tampil di toko.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($looks as $look)
                <article class="flex flex-col overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-900 {{ $look->is_active ? '' : 'opacity-60' }}">
                    <div class="relative grid grid-cols-3 items-end gap-1 bg-gradient-to-b from-[#F3ECE2] to-[#FAF7F2] px-2 pt-3">
                        @foreach(['side_image' => 'Samping', 'front_image' => 'Depan', 'back_image' => 'Belakang'] as $field => $label)
                            <div class="flex flex-col items-center">
                                @if($look->{$field})
                                    <img src="{{ $look->{$field} }}" alt="{{ $label }}" loading="lazy" class="{{ $field === 'front_image' ? 'h-40' : 'h-32' }} w-auto object-contain">
                                @else
                                    <div class="grid h-32 w-full place-items-center text-[10px] text-neutral-400">—</div>
                                @endif
                            </div>
                        @endforeach
                        <span class="absolute left-2 top-2">
                            <x-admin.status-pill :tone="$look->is_active ? 'success' : 'neutral'" :label="$look->is_active ? 'Tampil' : 'Disembunyikan'" />
                        </span>
                        <span class="absolute right-2 top-2 rounded-full bg-black/70 px-2 py-0.5 font-mono text-[10px] text-white">#{{ $look->sort_order }}</span>
                    </div>
                    <div class="flex flex-1 flex-col gap-3 p-4">
                        <div>
                            <h3 class="text-sm font-bold text-white">{{ $look->title }}</h3>
                            <p class="mt-0.5 text-[11px] text-neutral-400">
                                {{ $look->product?->name ?? 'Produk tidak ditemukan' }}
                                @if($look->variant_sku) · <span class="font-mono">{{ $look->variant_sku }}</span>@endif
                            </p>
                        </div>
                        <div class="mt-auto flex items-center gap-2 text-xs">
                            <a href="{{ route('admin.store.looks.edit', $look->id) }}" class="flex-1 rounded-lg border border-neutral-700 py-2 text-center font-semibold text-neutral-200 hover:bg-neutral-800">Edit</a>
                            <form method="POST" action="{{ route('admin.store.looks.toggle', $look->id) }}" class="flex-1">
                                @csrf @method('PATCH')
                                <button class="w-full rounded-lg border border-neutral-700 py-2 font-semibold text-neutral-300 hover:bg-neutral-800">{{ $look->is_active ? 'Sembunyikan' : 'Tampilkan' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.store.looks.destroy', $look->id) }}" onsubmit="return confirm('Hapus look ini dari beranda?')">
                                @csrf @method('DELETE')
                                <button class="rounded-lg border border-rose-900/60 px-3 py-2 text-rose-300 hover:bg-rose-950/50" aria-label="Hapus">
                                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M15 7V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
