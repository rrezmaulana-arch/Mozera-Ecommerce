@extends('layouts.admin')

@section('title', $product->name . ' — ITSFRIDAY Admin')
@section('page_title', 'Detail Produk & Stok SKU')
@section('page_subtitle', $product->name . ' (' . ($product->series?->name ?? 'Non-Seri') . ')')

@section('content')
<div class="space-y-6">
    <!-- Odoo-Style Smart Buttons Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.store.products.index') }}" class="text-xs text-neutral-400 hover:text-white">&larr; Kembali ke Katalog</a>
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <div class="rounded-xl border border-neutral-800 bg-[#121215] px-3.5 py-2">
                <span class="block text-[9px] uppercase tracking-wider text-neutral-500">Total Stok Siap</span>
                <span class="font-mono font-bold text-emerald-400">{{ $totalStock ?? 0 }} pcs</span>
            </div>
            <div class="rounded-xl border border-neutral-800 bg-[#121215] px-3.5 py-2">
                <span class="block text-[9px] uppercase tracking-wider text-neutral-500">Varian SKU</span>
                <span class="font-mono font-bold text-white">{{ $product->skus->count() }}</span>
            </div>
            <a href="{{ route('admin.store.reviews.index') }}" class="rounded-xl border border-neutral-800 bg-[#121215] hover:border-[#BA805E] px-3.5 py-2 transition-colors">
                <span class="block text-[9px] uppercase tracking-wider text-neutral-500">Ulasan</span>
                <span class="font-mono font-bold text-[#DCC3AD]">{{ $product->reviews_count ?? 0 }}</span>
            </a>
        </div>
    </div>

    <!-- Top Details Card -->
    <div class="bg-neutral-900 border border-neutral-800 rounded-3xl p-6 shadow-sm">
        <div class="flex flex-col md:flex-row gap-6 items-start">
            <img src="{{ $product->primary_image }}" alt="{{ $product->name }}" class="w-32 h-40 object-cover rounded-2xl bg-neutral-800 flex-shrink-0">
            <div class="flex-1 space-y-2">
                <div class="flex items-center gap-2">
                    <span class="text-xs px-2.5 py-0.5 rounded-full font-bold bg-brand-500/20 text-brand-300 border border-brand-500/30">
                        {{ $product->series?->name ?? 'Non-Seri' }}
                    </span>
                    <span class="text-xs text-neutral-400 capitalize">• {{ $product->category }}</span>
                    @if($product->length_cm)
                        <span class="text-xs text-neutral-400">• Panjang: <strong>{{ $product->length_cm }} cm</strong></span>
                    @endif
                </div>
                <h2 class="text-xl font-bold text-white">{{ $product->name }}</h2>
                <p class="text-xs text-neutral-400 leading-relaxed">{{ $product->description }}</p>
                <div class="pt-2 text-xs flex flex-wrap items-center gap-4 text-neutral-400">
                    <span>Material: <strong class="text-white">{{ $product->material }}</strong></span>
                    <span>Status: <strong class="text-emerald-400">{{ $product->is_active ? 'Aktif di Toko' : 'Non-Aktif' }}</strong></span>
                    <a href="{{ route('shop.product', $product->slug) }}" target="_blank" class="text-brand-300 hover:underline">Lihat Tampilan Toko ↗</a>
                    <a href="{{ route('admin.store.products.edit', $product->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1 bg-[#BA805E] hover:bg-[#a66f4e] text-white font-bold rounded-lg shadow-sm transition-colors text-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit Produk & Varian
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Variant stock -->
    <div class="bg-neutral-900 border border-neutral-800 rounded-3xl p-6 shadow-sm space-y-4">
        <h3 class="text-xs font-bold uppercase tracking-wider text-neutral-400">Stok per varian</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-neutral-300">
                <thead class="text-[10px] uppercase tracking-wider text-neutral-500 border-b border-neutral-800">
                    <tr>
                        <th class="py-3 px-3">Kode SKU</th>

                        <th class="py-3 px-3">Warna / Ukuran</th>
                        <th class="py-3 px-3">Harga Jual</th>
                        <th class="py-3 px-3">HPP (Cost)</th>

                        <th class="py-3 px-3 text-center">Direservasi</th>
                        <th class="py-3 px-3">Tersedia dijual</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-800/60 font-normal">
                    @foreach($product->skus as $sku)
                        @php
                            $balance = $stockBalances->get($sku->id);
                            $resv = $balance?->reserved_qty ?? 0;
                            $avail = $balance?->available_qty ?? 0;
                        @endphp
                        <tr id="stok-{{ $sku->id }}" class="hover:bg-neutral-800/40 transition-colors">
                            <td class="py-3 px-3 font-mono font-bold text-white">{{ $sku->sku_code }}</td>
                            <td class="py-3 px-3">{{ $sku->color }} / {{ $sku->size }}</td>
                            <td class="py-3 px-3 font-semibold text-white">{{ \App\Modules\Shared\Money\Money::format($sku->price_idr) }}</td>
                            <td class="py-3 px-3 text-neutral-400">{{ \App\Modules\Shared\Money\Money::format($sku->cost_idr) }}</td>
                            <td class="py-3 px-3 text-center text-amber-400">{{ $resv }} pcs</td>
                            <td class="py-3 px-3">
                                <form method="POST" action="{{ route('admin.store.products.stock', $product->id) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="sku_id" value="{{ $sku->id }}">
                                    <input type="number" name="available_qty" min="0" max="1000000" value="{{ $avail }}" required
                                        aria-label="Stok tersedia untuk {{ $sku->sku_code }}" class="w-24 rounded-md border border-neutral-700 bg-neutral-950 px-3 py-2 text-white">
                                    <button type="submit" class="rounded-md border border-neutral-700 px-3 py-2 text-white hover:bg-neutral-800">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Odoo-Style Chatter (Audit History) -->
    @if(!empty($chatter) && $chatter->isNotEmpty())
    <div class="bg-[#121215] border border-neutral-800 rounded-2xl p-6 space-y-4">
        <h3 class="text-xs font-bold uppercase tracking-wider text-neutral-400">Chatter &amp; Jejak Perubahan</h3>
        <div class="divide-y divide-neutral-800/70 text-xs">
            @foreach($chatter as $log)
                <div class="py-3 flex items-start justify-between gap-4">
                    <div>
                        <p class="font-semibold text-white">{{ $log->actor_name ?? 'Sistem' }} <span class="font-mono text-[10px] text-[#DCC3AD] ml-1">{{ $log->action }}</span></p>
                        <p class="text-[11px] text-neutral-400 mt-0.5 font-mono">{{ \Illuminate\Support\Str::limit((string) $log->new_values, 140) }}</p>
                    </div>
                    <span class="shrink-0 font-mono text-[10px] text-neutral-500">{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y H:i') }}</span>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

