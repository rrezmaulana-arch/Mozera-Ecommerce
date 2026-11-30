@extends('layouts.shop')

@section('title', 'Checkout Pengiriman — MOZÉRA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="font-serif text-3xl font-bold text-neutral-900">Checkout Pengiriman</h1>
        <p class="text-xs text-neutral-500 mt-1">Lengkapi alamat pengiriman untuk proses reservasi stok dan pembayaran.</p>
    </div>

    <form action="{{ route('shop.checkout.process') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Form Fields (Col 7) -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Kontak Pelanggan -->
                <div class="bg-white rounded-3xl border border-neutral-200/80 p-6 shadow-sm space-y-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-neutral-900 flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full bg-neutral-900 text-white flex items-center justify-center text-[10px]">1</span>
                        Informasi Kontak & Akun
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-neutral-600 mb-1">Nama Lengkap *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required placeholder="Contoh: Aulia Rahma" class="w-full px-3.5 py-2.5 bg-neutral-50 border border-neutral-300 rounded-xl focus:ring-1 focus:ring-neutral-900">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-neutral-600 mb-1">Nomor WhatsApp / HP *</label>
                            <input type="tel" id="checkout-phone" name="customer_phone" value="{{ old('customer_phone') }}" required placeholder="08123456789" onblur="checkLoyaltyBalance()" class="w-full px-3.5 py-2.5 bg-white border border-[#D8CEBF] focus:border-neutral-950 focus:outline-none">
                        </div>
                    </div>

                    <div class="text-xs">
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-neutral-600 mb-1">Alamat Email (Kunci Pelacakan &amp; Poin Loyalitas) *</label>
                        <div class="flex gap-2">
                            <input type="email" id="checkout-email" name="customer_email" value="{{ old('customer_email') }}" required placeholder="aulia@example.com" onblur="checkLoyaltyBalance()" class="flex-1 px-3.5 py-2.5 bg-neutral-50 border border-neutral-300 rounded-xl focus:ring-1 focus:ring-neutral-900">
                            <button type="button" onclick="checkLoyaltyBalance()" class="shrink-0 px-3.5 py-2.5 rounded-xl border border-neutral-300 bg-white hover:border-neutral-900 text-[11px] font-semibold text-neutral-800 transition-colors cursor-pointer">
                                Cek Poin
                            </button>
                        </div>
                        <p class="text-[10px] text-neutral-400 mt-1">Gunakan email ini untuk melacak pesanan, retur, dan menukar poin loyalitas.</p>
                    </div>

                    <!-- Loyalty Point Redemption Box (Shown when email has points > 0) -->
                    <div id="loyalty-box" class="hidden rounded-2xl border border-[#E5D5C3] bg-[#FAF6F0] p-4 text-xs space-y-2">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox" id="use-loyalty-checkbox" name="use_loyalty_points" value="1" onchange="recalculateTotal()" class="mt-0.5 rounded border-neutral-400 text-[#BA805E] focus:ring-[#BA805E]">
                            <div class="space-y-0.5">
                                <span class="font-bold text-neutral-900 block">
                                    Tukar Poin Loyalitas (<span id="loyalty-points-text">0</span> poin)
                                </span>
                                <span class="text-[11px] text-[#8A4F35] block" id="loyalty-value-text">
                                    Hemat hingga Rp 0 (1 poin = Rp 1.000, maks. 50% subtotal)
                                </span>
                            </div>
                        </label>
                    </div>
                    <p id="loyalty-empty-msg" class="hidden text-[11px] text-neutral-500"></p>

                    <!-- Consent Checkbox (UU PDP Compliance) -->
                    <div class="pt-2">
                        <label class="flex items-start gap-2.5 cursor-pointer text-xs text-neutral-600">
                            <input type="checkbox" name="marketing_consent" value="1" checked class="mt-0.5 rounded border-neutral-300 text-neutral-900 focus:ring-neutral-900">
                            <span>Saya bersedia menerima kabar rilis drop terbaru, panduan styling, dan penawaran eksklusif dari MOZÉRA via email.</span>
                        </label>
                    </div>
                </div>

                <!-- Alamat Pengiriman -->
                <div class="bg-white rounded-3xl border border-neutral-200/80 p-6 shadow-sm space-y-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-neutral-900 flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full bg-neutral-900 text-white flex items-center justify-center text-[10px]">2</span>
                        Alamat Pengiriman
                    </h3>

                    <div class="text-xs">
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-neutral-600 mb-1">Alamat Lengkap & Patokan Jalan *</label>
                        <textarea name="shipping_address" rows="3" required placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan" class="w-full px-3.5 py-2.5 bg-neutral-50 border border-neutral-300 rounded-xl focus:ring-1 focus:ring-neutral-900">{{ old('shipping_address') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-neutral-600 mb-1">Kota / Kabupaten *</label>
                            <input type="text" name="shipping_city" value="{{ old('shipping_city') }}" required class="w-full px-3.5 py-2.5 bg-neutral-50 border border-neutral-300 rounded-xl focus:ring-1 focus:ring-neutral-900">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-neutral-600 mb-1">Provinsi *</label>
                            <input type="text" id="shipping-province" name="shipping_province" value="{{ old('shipping_province') }}" required placeholder="Contoh: DKI Jakarta, Jawa Timur, Bali" oninput="recalculateShippingByProvince()" class="w-full px-3.5 py-2.5 bg-neutral-50 border border-neutral-300 rounded-xl focus:ring-1 focus:ring-neutral-900">
                        </div>
                    </div>

                    <!-- Courier Selector -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-neutral-600">Pilih Kurir Ekspedisi *</label>
                            @if($cart->total >= ($freeShippingThreshold ?? 500000))
                                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Gratis Ongkir Aktif</span>
                            @endif
                        </div>
                        <div class="grid grid-cols-3 gap-3">
                            @foreach($courierRates as $courier => $rate)
                                <label class="cursor-pointer rounded-lg border border-neutral-300 p-3 text-center text-xs hover:border-neutral-900 has-[:checked]:border-neutral-950 has-[:checked]:bg-neutral-900 has-[:checked]:text-white">
                                    <input type="radio" name="shipping_courier" value="{{ $courier }}" @checked(old('shipping_courier', 'JNE') === $courier)
                                        class="sr-only" onchange="recalculateShippingByProvince()">
                                    <span class="block font-bold">{{ $courier }}</span>
                                    <span class="mt-1 block opacity-80" data-courier-rate="{{ $courier }}">
                                        {{ $rate === 0 ? 'GRATIS' : \App\Modules\Shared\Money\Money::format($rate) }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary & Pay Button (Col 5) -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-3xl border border-neutral-200/80 p-6 shadow-sm space-y-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-neutral-900">Item Pesanan ({{ $cart->item_count }})</h3>
                    
                    <div class="divide-y divide-neutral-100 max-h-72 overflow-y-auto">
                        @foreach($cart->items as $item)
                            <div class="py-3 flex items-center justify-between text-xs">
                                <div class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded bg-neutral-100 font-bold flex items-center justify-center text-[10px] text-neutral-700">{{ $item->quantity }}x</span>
                                    <div>
                                        <p class="font-bold text-neutral-900 truncate w-40">{{ $item->sku->product->name }}</p>
                                        <p class="text-[10px] text-neutral-500">{{ $item->sku->color }} ({{ $item->sku->size }})</p>
                                    </div>
                                </div>
                                <span class="font-semibold text-neutral-900">{{ \App\Modules\Shared\Money\Money::format($item->subtotal) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-4 border-t border-neutral-100 space-y-2 text-xs">
                        <div class="flex justify-between text-neutral-600">
                            <span>Subtotal</span>
                            <span class="font-semibold text-neutral-900">{{ \App\Modules\Shared\Money\Money::format($cart->total) }}</span>
                        </div>
                        @if($discountIdr > 0)
                            <div class="flex justify-between text-emerald-700">
                                <span>Voucher ({{ $voucher->code }})</span>
                                <span class="font-semibold">- {{ \App\Modules\Shared\Money\Money::format($discountIdr) }}</span>
                            </div>
                        @endif
                        <div id="loyalty-discount-row" class="hidden flex justify-between text-[#8A4F35]">
                            <span>Tukar Poin Loyalitas</span>
                            <span id="loyalty-discount-display" class="font-semibold">- Rp 0</span>
                        </div>
                        <div class="flex justify-between text-neutral-600">
                            <span>Ongkos Kirim</span>
                            <span id="shipping-display" class="font-semibold text-neutral-900">{{ \App\Modules\Shared\Money\Money::format($shippingCostIdr) }}</span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-neutral-100 flex justify-between items-baseline">
                        <span class="text-xs font-bold uppercase tracking-wider text-neutral-900">Total Tagihan</span>
                        <span id="grand-total-display" class="font-serif text-2xl font-bold text-neutral-950">
                            {{ \App\Modules\Shared\Money\Money::format(max(0, $cart->total - $discountIdr + $shippingCostIdr)) }}
                        </span>
                    </div>

                    <button type="submit" class="w-full py-4 bg-neutral-950 hover:bg-[#BA805E] text-white font-bold text-xs uppercase tracking-[0.18em] transition-colors cursor-pointer">
                        Buat Pesanan &amp; Bayar &rarr;
                    </button>

                    <div class="p-3 bg-neutral-50 rounded-xl border border-neutral-200 text-[10px] text-neutral-500 space-y-1">
                        <p class="font-semibold text-neutral-700">Prinsip Keamanan Stok:</p>
                        <p>Stok disisihkan setelah pesanan dibuat. Simpan nomor pesanan untuk mengecek status pembayaran.</p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    const subtotal = {{ $cart->total }};
    const voucherDiscount = {{ $discountIdr }};
    const freeShipThreshold = {{ $freeShippingThreshold ?? 500000 }};
    const baseCourierRates = @json(\App\Modules\Store\Services\ShippingRateService::BASE_RATES);
    let currentShipping = {{ $shippingCostIdr }};
    let availableLoyaltyDiscount = 0;

    function getZoneSurcharge(prov) {
        const p = (prov || '').toLowerCase().trim();
        if (!p || p.includes('jakarta') || p.includes('banten') || p.includes('jawa barat')) return 0;
        if (p.includes('jawa') || p.includes('yogyakarta') || p.includes('diy')) return 5000;
        if (p.includes('bali') || p.includes('sumatera') || p.includes('lampung') || p.includes('riau') || p.includes('jambi') || p.includes('bengkulu') || p.includes('aceh') || p.includes('bangka')) return 12000;
        if (p.includes('kalimantan') || p.includes('sulawesi') || p.includes('nusa tenggara') || p.includes('ntb') || p.includes('ntt')) return 18000;
        if (p.includes('papua') || p.includes('maluku')) return 30000;
        return 7000;
    }

    function recalculateShippingByProvince() {
        const prov = document.getElementById('shipping-province')?.value || '';
        const surcharge = getZoneSurcharge(prov);
        const isFree = subtotal >= freeShipThreshold;
        const selectedCourier = document.querySelector('input[name="shipping_courier"]:checked')?.value || 'JNE';

        Object.keys(baseCourierRates).forEach(c => {
            const cost = isFree ? 0 : (baseCourierRates[c] + surcharge);
            const label = document.querySelector(`[data-courier-rate="${c}"]`);
            if (label) label.innerText = cost === 0 ? 'GRATIS' : ('Rp ' + cost.toLocaleString('id-ID'));
            if (c === selectedCourier) currentShipping = cost;
        });

        recalculateTotal();
    }

    function recalculateTotal() {
        const useLoyalty = document.getElementById('use-loyalty-checkbox')?.checked;
        const maxAllowed = Math.floor(Math.max(0, subtotal - voucherDiscount) * 0.5 / 1000) * 1000;
        const loyaltyDisc = useLoyalty ? Math.min(availableLoyaltyDiscount, maxAllowed) : 0;

        const row = document.getElementById('loyalty-discount-row');
        const disp = document.getElementById('loyalty-discount-display');
        if (row && disp) {
            row.classList.toggle('hidden', loyaltyDisc <= 0);
            disp.innerText = '- Rp ' + loyaltyDisc.toLocaleString('id-ID');
        }

        document.getElementById('shipping-display').innerText = currentShipping === 0 ? 'GRATIS' : ('Rp ' + currentShipping.toLocaleString('id-ID'));
        const grandTotal = Math.max(0, subtotal - voucherDiscount - loyaltyDisc + currentShipping);
        document.getElementById('grand-total-display').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
    }

    async function checkLoyaltyBalance() {
        const emailInput = document.getElementById('checkout-email');
        const phoneInput = document.getElementById('checkout-phone');
        const email = (emailInput?.value || '').trim();
        const phone = (phoneInput?.value || '').trim();
        const box = document.getElementById('loyalty-box');
        const emptyMsg = document.getElementById('loyalty-empty-msg');
        if (!email || !email.includes('@')) return;
        if (phone.replace(/\D/g, '').length < 4) {
            emptyMsg.innerText = 'Isi Nomor WhatsApp / HP Anda terlebih dahulu untuk verifikasi saldo poin.';
            emptyMsg.classList.remove('hidden');
            box.classList.add('hidden');
            return;
        }

        try {
            const res = await fetch('{{ route('shop.checkout.loyalty-check') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ email, phone })
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data.points > 0) {
                availableLoyaltyDiscount = data.max_discount_idr;
                const maxUsable = Math.min(availableLoyaltyDiscount, Math.floor(Math.max(0, subtotal - voucherDiscount) * 0.5 / 1000) * 1000);
                document.getElementById('loyalty-points-text').innerText = data.points.toLocaleString('id-ID');
                document.getElementById('loyalty-value-text').innerText = `Potongan Rp ${maxUsable.toLocaleString('id-ID')} (1 poin = Rp 1.000, maks. 50% subtotal)`;
                box.classList.remove('hidden');
                emptyMsg.classList.add('hidden');
            } else {
                availableLoyaltyDiscount = 0;
                const cb = document.getElementById('use-loyalty-checkbox');
                if (cb) cb.checked = false;
                box.classList.add('hidden');
                emptyMsg.innerText = 'Belum ada saldo poin loyalitas untuk email ini. Poin akan terkumpul otomatis dari pesanan ini.';
                emptyMsg.classList.remove('hidden');
            }
            recalculateTotal();
        } catch (e) {}
    }
</script>
@endsection

