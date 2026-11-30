@extends('layouts.admin')

@section('title', 'Poin Loyalitas — MOZÉRA CRM')
@section('page_title', 'Program Poin Loyalitas Pelanggan')
@section('page_subtitle', 'Pencatatan Poin Otomatis dari Transaksi Lunas (Append-Only)')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <!-- Points Ledger (Col 8) -->
    <div class="lg:col-span-8 bg-neutral-900 border border-neutral-800 rounded-3xl overflow-hidden shadow-sm">
        <!-- Stats Bar -->
        <div class="p-6 border-b border-neutral-800 grid grid-cols-2 gap-4">
            <div>
                <span class="text-[10px] text-neutral-400 uppercase tracking-wider font-bold">Total Poin Diterbitkan</span>
                <p class="font-bold text-2xl text-emerald-400 mt-1">+{{ number_format($totalPointsIssued, 0, ',', '.') }} Poin</p>
            </div>
            <div>
                <span class="text-[10px] text-neutral-400 uppercase tracking-wider font-bold">Total Poin Ditukarkan</span>
                <p class="font-bold text-2xl text-rose-400 mt-1">-{{ number_format($totalPointsRedeemed, 0, ',', '.') }} Poin</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-neutral-300">
                <thead class="text-[10px] uppercase tracking-wider text-neutral-500 border-b border-neutral-800 bg-neutral-950/40">
                    <tr>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Pelanggan</th>
                        <th class="py-3 px-4">Tipe</th>
                        <th class="py-3 px-4 text-center">Poin</th>
                        <th class="py-3 px-4">Keterangan / Order</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-800/60 font-normal">
                    @forelse($ledgers as $l)
                        <tr class="hover:bg-neutral-800/40 transition-colors">
                            <td class="py-3.5 px-4 font-mono text-neutral-400 whitespace-nowrap">{{ $l->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3.5 px-4">
                                <p class="font-bold text-white">{{ $l->customer->name }}</p>
                                <p class="text-[10px] text-neutral-500">{{ $l->customer->email }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($l->transaction_type === 'EARN_PURCHASE')
                                    <x-admin.status-pill tone="success" label="Belanja Otomatis" />
                                @elseif($l->transaction_type === 'REDEEM_ORDER')
                                    <x-admin.status-pill tone="brand" label="Penukaran" />
                                @else
                                    <x-admin.status-pill tone="neutral" :label="$l->transaction_type" />
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono font-bold text-sm {{ $l->points > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                                {{ $l->points > 0 ? "+{$l->points}" : $l->points }}
                            </td>
                            <td class="py-3.5 px-4 text-neutral-400">{{ $l->notes }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-neutral-500">Belum ada transaksi poin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-neutral-800">
            {{ $ledgers->links() }}
        </div>
    </div>

    <!-- Aturan Otomatis & Top Saldo (Col 4) -->
    <div class="lg:col-span-4 space-y-6">
        <div class="bg-neutral-900 border border-neutral-800 rounded-3xl p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-neutral-800 pb-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#DCC3AD]">Sistem Poin Otomatis</h3>
                <x-admin.status-pill tone="success" label="Otomatis" :pulse="true" />
            </div>
            <ul class="space-y-2.5 text-xs text-neutral-300 leading-relaxed">
                <li class="flex items-start gap-2">
                    <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-emerald-400"></span>
                    <span>Pelanggan memperoleh <strong>1 poin setiap Rp10.000</strong> total transaksi.</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-emerald-400"></span>
                    <span>Poin dicatat otomatis saat pembayaran pesanan terkonfirmasi (<strong>Lunas</strong>), tanpa input manual admin.</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-[#BA805E]"></span>
                    <span>Buku besar bersifat <em>append-only</em> dan idempoten per nomor pesanan.</span>
                </li>
            </ul>
        </div>

        <div class="bg-neutral-900 border border-neutral-800 rounded-3xl p-6 shadow-sm space-y-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-neutral-400 border-b border-neutral-800 pb-2">Saldo Poin Tertinggi</h3>
            @forelse($topEarners as $row)
                <div class="flex items-center justify-between text-xs py-1">
                    <div class="min-w-0">
                        <p class="font-semibold text-white truncate">{{ $row->customer?->name ?? 'Pelanggan' }}</p>
                        <p class="text-[10px] text-neutral-500 truncate">{{ $row->customer?->email }}</p>
                    </div>
                    <span class="shrink-0 font-mono font-bold text-emerald-400">{{ number_format($row->balance, 0, ',', '.') }} pts</span>
                </div>
            @empty
                <p class="text-xs text-neutral-500">Belum ada saldo poin aktif.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
