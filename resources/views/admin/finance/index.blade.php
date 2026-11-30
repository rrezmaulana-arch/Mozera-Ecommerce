@extends('layouts.admin')

@section('title', 'Accounting & Margin — MOZÉRA ERP')
@section('page_title', 'Accounting & Analisis Margin')
@section('page_subtitle', 'Rekap omzet, HPP (cost), potongan promo, dan laba kotor dari pesanan lunas')

@section('content')
<div class="space-y-6">
    <!-- Top KPI Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-xl border border-neutral-800 bg-[#121215] p-5">
            <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400">Omzet Terbayar ({{ $orderCount }} Order)</span>
            <p class="mt-2 font-mono text-2xl font-bold text-white tabular-nums">{{ \App\Modules\Shared\Money\Money::format($grossRevenue) }}</p>
            <p class="mt-1 text-[11px] text-neutral-500">Termasuk ongkir {{ \App\Modules\Shared\Money\Money::format($totalShipping) }}</p>
        </div>
        <div class="rounded-xl border border-neutral-800 bg-[#121215] p-5">
            <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400">Total HPP (Modal Produk)</span>
            <p class="mt-2 font-mono text-2xl font-bold text-amber-300 tabular-nums">{{ \App\Modules\Shared\Money\Money::format($totalCogs) }}</p>
            <p class="mt-1 text-[11px] text-neutral-500">Berdasarkan `cost_idr` saat transaksi</p>
        </div>
        <div class="rounded-xl border border-neutral-800 bg-[#121215] p-5">
            <span class="text-[10px] font-bold uppercase tracking-wider text-neutral-400">Total Diskon &amp; Poin</span>
            <p class="mt-2 font-mono text-2xl font-bold text-rose-300 tabular-nums">-{{ \App\Modules\Shared\Money\Money::format($totalDiscount) }}</p>
            <p class="mt-1 text-[11px] text-neutral-500">Voucher + penukaran poin loyalitas</p>
        </div>
        <div class="rounded-xl border border-[#BA805E]/40 bg-[#181412] p-5">
            <span class="text-[10px] font-bold uppercase tracking-wider text-[#DCC3AD]">Laba Kotor (Gross Margin)</span>
            <p class="mt-2 font-mono text-2xl font-bold text-emerald-400 tabular-nums">{{ \App\Modules\Shared\Money\Money::format($grossProfit) }}</p>
            <p class="mt-1 text-[11px] text-emerald-300/80">Margin bersih produk: <strong>{{ $marginPct }}%</strong></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Breakdown per Channel -->
        <div class="lg:col-span-5 rounded-xl border border-neutral-800 bg-[#121215] overflow-hidden">
            <div class="px-5 py-4 border-b border-neutral-800">
                <h2 class="text-xs font-bold uppercase tracking-wider text-neutral-300">Performa per Kanal Penjualan</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-neutral-300">
                    <thead class="bg-[#0e0e11] text-[10px] uppercase tracking-wider text-neutral-500 border-b border-neutral-800">
                        <tr>
                            <th class="py-3 px-4">Kanal</th>
                            <th class="py-3 px-4 text-center">Order</th>
                            <th class="py-3 px-4 text-right">Omzet</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-800/60">
                        @forelse($byChannel as $ch)
                            <tr class="hover:bg-neutral-800/30">
                                <td class="py-3 px-4 font-semibold text-white">{{ $ch->channel_name }}</td>
                                <td class="py-3 px-4 text-center font-mono">{{ $ch->orders_count }}</td>
                                <td class="py-3 px-4 text-right font-mono font-semibold text-white">{{ \App\Modules\Shared\Money\Money::format((int) $ch->revenue_idr) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-6 text-center text-neutral-500">Belum ada transaksi lunas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Breakdown per Product -->
        <div class="lg:col-span-7 rounded-xl border border-neutral-800 bg-[#121215] overflow-hidden">
            <div class="px-5 py-4 border-b border-neutral-800">
                <h2 class="text-xs font-bold uppercase tracking-wider text-neutral-300">Margin per Produk Terlaris</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-neutral-300">
                    <thead class="bg-[#0e0e11] text-[10px] uppercase tracking-wider text-neutral-500 border-b border-neutral-800">
                        <tr>
                            <th class="py-3 px-4">Produk</th>
                            <th class="py-3 px-4 text-center">Terjual</th>
                            <th class="py-3 px-4 text-right">Penjualan</th>
                            <th class="py-3 px-4 text-right">HPP</th>
                            <th class="py-3 px-4 text-right">Laba Kotor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-800/60">
                        @forelse($byProduct as $prod)
                            @php $profit = max(0, (int) $prod->revenue_idr - (int) $prod->cogs_idr); @endphp
                            <tr class="hover:bg-neutral-800/30">
                                <td class="py-3 px-4 font-semibold text-white">{{ $prod->product_name }}</td>
                                <td class="py-3 px-4 text-center font-mono">{{ $prod->qty_sold }} pcs</td>
                                <td class="py-3 px-4 text-right font-mono">{{ \App\Modules\Shared\Money\Money::format((int) $prod->revenue_idr) }}</td>
                                <td class="py-3 px-4 text-right font-mono text-neutral-400">{{ \App\Modules\Shared\Money\Money::format((int) $prod->cogs_idr) }}</td>
                                <td class="py-3 px-4 text-right font-mono font-bold text-emerald-400">{{ \App\Modules\Shared\Money\Money::format($profit) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-neutral-500">Belum ada penjualan produk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
