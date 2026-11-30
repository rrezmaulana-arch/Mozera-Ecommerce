@extends('layouts.shop')

@section('title', 'Pembayaran Pesanan #' . $order->order_number . ' — MOZÉRA')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
    <!-- Editorial Header -->
    <div class="text-center mb-8 space-y-2">
        <span class="text-[10px] uppercase tracking-[0.28em] text-[#8A4F35] font-semibold block">Gerbang Pembayaran Aman</span>
        <h1 class="font-serif text-3xl sm:text-4xl font-medium text-neutral-950 tracking-tight">Pembayaran Pesanan</h1>
        <p class="text-xs text-neutral-500">Nomor Pesanan: <strong class="font-mono text-neutral-900">{{ $order->order_number }}</strong></p>
    </div>

    <!-- Payment Container -->
    <div class="bg-white border border-[#E6DDD0] overflow-hidden">

        <!-- Top Status Bar -->
        <div class="bg-[#161311] text-white p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-[10px] uppercase tracking-[0.2em] text-neutral-400">Total yang Harus Dibayar</p>
                <p class="font-sans tabular-nums text-2xl sm:text-3xl font-semibold text-[#E8CCB3] mt-1">
                    {{ \App\Modules\Shared\Money\Money::format($order->grand_total_idr) }}
                </p>
            </div>
            <div class="sm:text-right">
                @if($order->status === 'pending_payment')
                    <span class="inline-block text-[10px] uppercase tracking-[0.18em] px-3 py-1 bg-amber-500/15 text-amber-200 border border-amber-400/30 font-semibold">
                        Menunggu Pembayaran
                    </span>
                    <p class="text-[10px] text-neutral-400 mt-1.5">Simpan nomor pesanan untuk pelacakan</p>
                @elseif($order->paid_at && $order->status !== 'cancelled')
                    <span class="inline-block text-[10px] uppercase tracking-[0.18em] px-3 py-1 bg-emerald-500/15 text-emerald-200 border border-emerald-400/30 font-semibold">
                        ✓ Pembayaran Diterima
                    </span>
                @elseif($order->status === 'cancelled')
                    <span class="inline-block text-[10px] uppercase tracking-[0.18em] px-3 py-1 bg-rose-500/15 text-rose-200 border border-rose-400/30 font-semibold">
                        Pesanan Dibatalkan
                    </span>
                @endif
            </div>
        </div>

        <div class="p-6 sm:p-8 space-y-6">

            {{-- Error from Midtrans gateway --}}
            @if(!empty($snapError))
            <div class="p-4 border-l-2 border-rose-700 bg-rose-50 text-xs sm:text-sm text-rose-900 flex items-start gap-3">
                <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M12 3a9 9 0 110 18A9 9 0 0112 3z"/></svg>
                <span>{{ $snapError }}</span>
            </div>
            @endif

            {{-- Already Paid --}}
            @if($order->paid_at && $order->status !== 'cancelled')
            <div class="text-center py-8 space-y-4">
                <span class="text-[10px] uppercase tracking-[0.26em] font-semibold text-emerald-800 block">Konfirmasi Lunas</span>
                <div>
                    <p class="font-serif text-2xl font-medium text-neutral-950">Pembayaran Berhasil</p>
                    <p class="text-xs sm:text-sm text-neutral-600 font-light mt-1">Pesanan Anda sedang disiapkan oleh tim butik MOZÉRA.</p>
                </div>
                <a href="{{ route('shop.tracking') }}" class="inline-block px-8 py-3.5 bg-neutral-950 hover:bg-[#BA805E] text-white text-[11px] uppercase tracking-[0.2em] font-semibold transition-colors">
                    Lacak Pesanan &rarr;
                </a>
            </div>

            {{-- Cancelled --}}
            @elseif($order->status === 'cancelled')
            <div class="text-center py-8 space-y-4">
                <span class="text-[10px] uppercase tracking-[0.26em] font-semibold text-rose-700 block">Dibatalkan</span>
                <div>
                    <p class="font-serif text-2xl font-medium text-neutral-950">Pesanan Dibatalkan</p>
                    <p class="text-xs sm:text-sm text-neutral-600 font-light mt-1">Reservasi stok telah dilepaskan. Silakan lanjutkan belanja Anda.</p>
                </div>
                <a href="{{ route('shop.catalog') }}" class="inline-block px-8 py-3.5 bg-neutral-950 hover:bg-[#BA805E] text-white text-[11px] uppercase tracking-[0.2em] font-semibold transition-colors">
                    Kembali ke Koleksi &rarr;
                </a>
            </div>

            {{-- Pending — Show Snap Pay Button --}}
            @elseif($order->status === 'pending_payment')

                {{-- Midtrans Snap Button --}}
                @if(!empty($snapToken))
                <div class="space-y-4">
                    <p class="text-xs sm:text-sm text-neutral-600 font-light">Pilih metode pembayaran (QRIS, Virtual Account, E-Wallet, atau Kartu) melalui Midtrans.</p>
                    <button id="snap-pay-btn"
                        class="w-full py-4 bg-neutral-950 hover:bg-[#BA805E] text-white font-semibold text-[11px] uppercase tracking-[0.22em] transition-colors flex items-center justify-center gap-3 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>Bayar Sekarang via Midtrans</span>
                    </button>

                    <p class="text-center text-[11px] text-neutral-500">
                        Transaksi dienkripsi dan diproses secara aman oleh Midtrans.
                    </p>
                </div>
                @endif

                {{-- Local / Testing Simulator --}}
                @if(app()->environment(['local', 'testing']))
                <div class="pt-5 border-t border-dashed border-[#DFD2C0] space-y-3">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-neutral-500 text-center">Simulator Pembayaran (Local / Sandbox Only)</p>

                    <form action="{{ route('shop.order.payment.simulate', $order->ulid) }}" method="POST">
                        @csrf
                        <input type="hidden" name="payment_method" value="qris">
                        <button type="submit" class="w-full py-3 bg-emerald-800 hover:bg-emerald-900 text-white font-semibold text-[11px] uppercase tracking-[0.18em] transition-colors flex items-center justify-center gap-2 cursor-pointer">
                            <span>Simulasikan Pembayaran Berhasil</span>
                        </button>
                    </form>

                    <form action="{{ route('shop.order.payment.expire', $order->ulid) }}" method="POST">
                        @csrf
                        <button type="submit" onclick="return confirm('Batalkan pesanan ini?')" class="w-full py-2.5 border border-[#D8CEBF] bg-[#FAF9F6] hover:bg-neutral-100 text-neutral-700 font-medium text-xs transition-colors cursor-pointer">
                            Simulasikan Kedaluwarsa / Batalkan
                        </button>
                    </form>
                </div>
                @endif

            @endif

            <!-- Order Summary -->
            <div class="border-t border-[#E6DDD0] pt-6 space-y-2.5 text-xs sm:text-sm">
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-neutral-500 mb-3">Ringkasan Pesanan</p>
                @foreach($order->items as $item)
                <div class="flex justify-between text-neutral-700 gap-4">
                    <span class="truncate">{{ $item->product_name }} <span class="text-neutral-500">({{ $item->variant_name }}) ×{{ $item->quantity }}</span></span>
                    <span class="font-medium tabular-nums shrink-0">{{ \App\Modules\Shared\Money\Money::format($item->subtotal_idr) }}</span>
                </div>
                @endforeach
                @if($order->discount_idr > 0)
                <div class="flex justify-between text-emerald-700">
                    <span>Diskon Voucher</span>
                    <span class="tabular-nums">−{{ \App\Modules\Shared\Money\Money::format($order->discount_idr) }}</span>
                </div>
                @endif
                <div class="flex justify-between text-neutral-500 text-xs">
                    <span>Ongkos Kirim ({{ $order->shipping_courier }})</span>
                    <span class="tabular-nums">{{ \App\Modules\Shared\Money\Money::format($order->shipping_cost_idr) }}</span>
                </div>
                <div class="flex justify-between font-semibold text-neutral-950 border-t border-[#E6DDD0] pt-3 mt-2">
                    <span>Total</span>
                    <span class="tabular-nums">{{ \App\Modules\Shared\Money\Money::format($order->grand_total_idr) }}</span>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Midtrans Snap.js Integration --}}
@if(!empty($snapToken) && $order->status === 'pending_payment')
<script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
<script>
    document.getElementById('snap-pay-btn').addEventListener('click', function () {
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function() {
                window.location.href = "{{ route('shop.tracking') }}";
            },
            onPending: function() {
                window.location.reload();
            },
            onError: function() {
                alert('Pembayaran gagal. Silakan coba lagi atau hubungi tim kami.');
                window.location.reload();
            },
            onClose: function() {}
        });
    });
</script>
@endif
@endsection
