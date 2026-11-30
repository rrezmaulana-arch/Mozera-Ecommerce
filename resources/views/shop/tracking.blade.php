@extends('layouts.shop')

@section('title', 'Lacak Status Pesanan — MOZÉRA')
@section('meta_description', 'Pantau status pesanan dan nomor resi pengiriman busana MOZÉRA secara mandiri dan real-time.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
    <!-- Editorial Header -->
    <div class="text-center max-w-xl mx-auto mb-10 space-y-2.5">
        <span class="text-[10px] uppercase tracking-[0.28em] font-semibold text-[#8A4F35] block">
            Pelacakan Mandiri 24/7
        </span>
        <h1 class="font-serif text-3xl sm:text-5xl font-medium text-neutral-950 tracking-tight leading-[1.08]">
            Lacak Perjalanan Pesanan
        </h1>
        <p class="text-xs sm:text-sm text-neutral-600 font-light leading-relaxed">
            Masukkan nomor pesanan beserta email atau 4 digit terakhir nomor HP untuk melihat status dan nomor resi pengiriman.
        </p>
    </div>

    <!-- Search Form -->
    <div class="bg-white border border-[#E6DDD0] p-6 sm:p-8 mb-8">
        <form action="{{ route('shop.tracking') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="order_number" class="block text-[10px] uppercase tracking-[0.18em] font-semibold text-neutral-700 mb-1.5">Nomor Pesanan *</label>
                    <input
                        type="text"
                        id="order_number"
                        name="order_number"
                        value="{{ request('order_number') ?? ($order ? $order->order_number : '') }}"
                        placeholder="Contoh: ORD-20261110-001"
                        class="w-full text-xs sm:text-sm px-4 py-3 bg-[#FAF9F6] border border-[#D8CEBF] focus:bg-white focus:outline-none focus:border-neutral-950 transition-colors font-mono placeholder:text-neutral-400 text-neutral-950"
                        required
                    >
                </div>
                <div>
                    <label for="verification" class="block text-[10px] uppercase tracking-[0.18em] font-semibold text-neutral-700 mb-1.5">Email Pemesan / 4 Digit Akhir No. HP *</label>
                    <input
                        type="text"
                        id="verification"
                        name="verification"
                        value="{{ request('verification') }}"
                        placeholder="Contoh: nama@email.com atau 4 digit HP"
                        class="w-full text-xs sm:text-sm px-4 py-3 bg-[#FAF9F6] border border-[#D8CEBF] focus:bg-white focus:outline-none focus:border-neutral-950 transition-colors placeholder:text-neutral-400 text-neutral-950"
                        required
                    >
                </div>
            </div>
            <div>
                <button
                    type="submit"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-3.5 bg-neutral-950 hover:bg-[#BA805E] text-white font-semibold text-[11px] tracking-[0.2em] uppercase transition-colors cursor-pointer"
                >
                    <span>Lacak Pesanan</span>
                    <span>&rarr;</span>
                </button>
            </div>
        </form>
    </div>

    @if($order)
        <!-- Order Result -->
        <div class="bg-white border border-[#E6DDD0] p-6 sm:p-8 space-y-8">
            <!-- Header Status -->
            <div class="flex flex-col sm:flex-row sm:items-start justify-between pb-6 border-b border-[#E6DDD0] gap-4">
                <div>
                    <span class="text-[10px] font-mono text-neutral-500 uppercase tracking-[0.2em]">Pesanan Terdaftar</span>
                    <h2 class="font-serif text-2xl sm:text-3xl font-medium text-neutral-950 mt-0.5">#{{ $order->order_number }}</h2>
                    <p class="text-xs text-neutral-600 mt-1.5 font-light">
                        Penerima: <strong class="font-medium text-neutral-900">{{ $order->customer_name }}</strong> ({{ $order->customer_phone }}) &bull; {{ $order->shipping_address }}, {{ $order->shipping_city }}
                    </p>
                </div>
                <div class="sm:text-right space-y-2">
                    @php
                        $statusBadge = match($order->status) {
                            'pending_payment' => 'bg-amber-50 text-amber-900 border-amber-300',
                            'paid', 'picking', 'packed', 'shipped' => 'bg-[#FAF6F0] text-[#8A4F35] border-[#DFD2C0]',
                            'delivered', 'completed' => 'bg-[#F4F8F4] text-emerald-900 border-emerald-300',
                            default => 'bg-neutral-100 text-neutral-800 border-neutral-300',
                        };
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 text-[10px] uppercase tracking-[0.18em] font-semibold border {{ $statusBadge }}">
                        {{ $order->statusLabel() }}
                    </span>
                    @if($order->shipments->isNotEmpty() && $order->shipments->first()->tracking_number)
                        @php $resi = $order->shipments->first()->tracking_number; @endphp
                        <div class="flex sm:justify-end items-center gap-2 text-xs font-mono text-neutral-800">
                            <span>Resi {{ $order->shipments->first()->courier_name }}:</span>
                            <code class="bg-[#FAF6F0] border border-[#E6DDD0] px-2 py-0.5 font-semibold text-neutral-950">{{ $resi }}</code>
                            <button type="button" onclick="copyTrackingNumber(@js($resi), this)" class="text-[10px] font-sans uppercase tracking-[0.14em] font-semibold text-[#8A4F35] hover:text-neutral-950 underline underline-offset-4 cursor-pointer">
                                Salin
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Stepper Progress Timeline -->
            <div>
                <h3 class="text-[10px] font-semibold uppercase tracking-[0.22em] text-neutral-600 mb-4">Perjalanan Paket Busana</h3>

                @php
                    $steps = [
                        ['id' => 'paid', 'title' => 'Pembayaran Lunas', 'desc' => 'Diverifikasi otomatis'],
                        ['id' => 'picking', 'title' => 'Disiapkan', 'desc' => 'Pesanan diproses tim toko'],
                        ['id' => 'packed', 'title' => 'Siap Dikirim', 'desc' => 'Pesanan sudah dikemas'],
                        ['id' => 'shipped', 'title' => 'Pengiriman Kurir', 'desc' => 'Menuju kota tujuan'],
                        ['id' => 'delivered', 'title' => 'Pesanan Diterima', 'desc' => 'Paket telah sampai'],
                    ];

                    $statusRank = [
                        'pending_payment' => 0,
                        'paid' => 1,
                        'picking' => 2,
                        'packed' => 3,
                        'shipped' => 4,
                        'delivered' => 5,
                        'completed' => 5,
                    ];
                    $currentRank = $statusRank[$order->status] ?? 0;
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-5 gap-2.5">
                    @foreach($steps as $index => $step)
                        @php
                            $stepRank = $index + 1;
                            $isComplete = $currentRank >= $stepRank;
                            $isCurrent = $currentRank === $stepRank;
                        @endphp
                        <div class="p-3.5 border {{ $isCurrent ? 'bg-neutral-950 text-white border-neutral-950' : ($isComplete ? 'bg-[#FAF6F0] border-[#DFD2C0] text-neutral-950' : 'bg-[#FAF9F6] border-[#EAE1D5] text-neutral-400') }}">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="text-[10px] font-mono uppercase tracking-wider opacity-70">0{{ $index + 1 }}</span>
                                @if($isComplete)
                                    <span class="text-xs font-semibold">✓</span>
                                @endif
                            </div>
                            <p class="text-xs font-semibold leading-tight">{{ $step['title'] }}</p>
                            <p class="text-[11px] mt-1 leading-snug font-light {{ $isCurrent ? 'text-neutral-300' : 'text-neutral-500' }}">{{ $step['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Ordered Items List -->
            <div class="pt-6 border-t border-[#E6DDD0]">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <h3 class="text-[10px] font-semibold uppercase tracking-[0.22em] text-neutral-600">Item Busana Terverifikasi</h3>
                    <div class="flex flex-wrap items-center gap-3">
                        @if(!empty($loyaltyBalance) && $loyaltyBalance > 0)
                            <span class="inline-flex items-center bg-[#FAF6F0] border border-[#E5D5C3] px-3 py-1 text-[11px] font-semibold text-[#8A4F35]">
                                Poin Anda: {{ number_format($loyaltyBalance, 0, ',', '.') }} pts
                            </span>
                        @endif
                        <form action="{{ route('shop.tracking.reorder', $order->order_number) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 bg-neutral-950 hover:bg-[#BA805E] px-5 py-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-white transition-colors cursor-pointer">
                                Pesan Lagi &rarr;
                            </button>
                        </form>
                    </div>
                </div>
                <div class="divide-y divide-[#EAE1D5] border-y border-[#EAE1D5]">
                    @foreach($order->items as $item)
                        <div class="py-3.5 flex items-center justify-between text-xs gap-4">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 bg-[#FAF6F0] border border-[#E6DDD0] font-mono font-semibold flex items-center justify-center text-[10px] text-neutral-800">{{ $item->quantity }}x</span>
                                <div>
                                    <p class="font-medium text-neutral-950">{{ $item->product_name }}</p>
                                    <p class="text-[11px] text-neutral-500">{{ $item->variant_name }} &bull; SKU: {{ $item->sku_code }}</p>
                                </div>
                            </div>
                            <span class="font-semibold tabular-nums text-neutral-950">{{ \App\Modules\Shared\Money\Money::format($item->subtotal_idr) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Return Option if delivered -->
            @if(in_array($order->status, ['delivered', 'completed']))
                <div class="p-5 bg-[#FAF6F0] border-l-2 border-[#BA805E] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs">
                    <div>
                        <p class="font-semibold text-neutral-950">Ukuran kurang pas atau ingin tukar warna?</p>
                        <p class="text-neutral-600 text-[11px] mt-0.5 font-light">Ajukan penukaran atau retur secara mandiri melalui portal retur kami.</p>
                    </div>
                    <a href="{{ route('shop.returns', ['order_number' => $order->order_number]) }}" class="px-6 py-2.5 bg-neutral-950 hover:bg-[#BA805E] text-white font-semibold tracking-[0.18em] uppercase text-[10px] whitespace-nowrap transition-colors">
                        Ajukan Retur &rarr;
                    </a>
                </div>
            @endif
        </div>
    @elseif(request('order_number'))
        <div class="p-8 text-center bg-white border border-[#E6DDD0] max-w-lg mx-auto space-y-2.5">
            <span class="text-[10px] uppercase tracking-[0.24em] font-semibold text-rose-700 block">Tidak Ditemukan</span>
            <h3 class="font-serif text-xl font-medium text-neutral-950">Pesanan Tidak Ditemukan</h3>
            <p class="text-xs text-neutral-600 leading-relaxed font-light">
                Nomor pesanan "{{ request('order_number') }}" tidak terdaftar atau data verifikasi tidak sesuai. Pastikan penulisan sesuai email konfirmasi Anda.
            </p>
        </div>
    @endif
</div>

<script>
    function copyTrackingNumber(text, btn) {
        if (!navigator.clipboard) return;
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.textContent;
            btn.textContent = 'Tersalin';
            setTimeout(() => { btn.textContent = orig; }, 1800);
        });
    }
</script>
@endsection
