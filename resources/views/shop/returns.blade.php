@extends('layouts.shop')

@section('title', 'Portal Pengajuan Retur Mandiri — MOZÉRA')
@section('meta_description', 'Ajukan retur atau penukaran ukuran produk MOZÉRA secara mandiri.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">

    <!-- Editorial Header -->
    <div class="text-center max-w-xl mx-auto mb-10 space-y-2.5">
        <span class="text-[10px] uppercase tracking-[0.28em] font-semibold text-[#8A4F35] block">
            Layanan Purna Jual
        </span>
        <h1 class="font-serif text-3xl sm:text-5xl font-medium text-neutral-950 tracking-tight leading-[1.08]">
            Portal Retur dan Penukaran
        </h1>
        <p class="text-xs sm:text-sm text-neutral-600 font-light leading-relaxed">
            Masukkan nomor pesanan dan email pemesan untuk memulai pengajuan penukaran ukuran atau retur.
        </p>
    </div>

    <!-- Search Box -->
    <div class="bg-white border border-[#E6DDD0] p-6 sm:p-8 mb-8">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <label for="order_number" class="text-[10px] uppercase tracking-[0.18em] font-semibold text-neutral-700">
                Cari Pesanan Anda
            </label>
            <span class="text-[11px] text-neutral-500">Berlaku untuk pesanan yang sudah diterima</span>
        </div>

        <form action="{{ route('shop.returns.lookup') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            @csrf
            <div class="sm:col-span-5">
                <input
                    type="text"
                    id="order_number"
                    name="order_number"
                    value="{{ old('order_number', request('order_number', $order?->order_number)) }}"
                    placeholder="Nomor pesanan (mis. ORD-...)"
                    class="w-full text-xs sm:text-sm px-4 py-3 bg-[#FAF9F6] border border-[#D8CEBF] focus:bg-white focus:outline-none focus:border-neutral-950 transition-colors font-mono placeholder:text-neutral-400 text-neutral-950"
                    required
                >
            </div>
            <div class="sm:col-span-4">
                <input
                    type="email"
                    name="customer_email"
                    required
                    aria-label="Email pemesan"
                    placeholder="Email pemesan"
                    class="w-full text-xs sm:text-sm px-4 py-3 bg-[#FAF9F6] border border-[#D8CEBF] focus:bg-white focus:outline-none focus:border-neutral-950 transition-colors placeholder:text-neutral-400 text-neutral-950"
                >
            </div>
            <div class="sm:col-span-3">
                <button
                    type="submit"
                    class="w-full h-full min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-3 bg-neutral-950 hover:bg-[#BA805E] text-white font-semibold text-[11px] tracking-[0.18em] uppercase transition-colors cursor-pointer"
                >
                    <span>Cari</span>
                    <span>&rarr;</span>
                </button>
            </div>
        </form>
    </div>

    <!-- 3-Step Concierge Guide (Hairline Editorial Grid) -->
    @if(!$order && !request('order_number'))
        <div class="grid grid-cols-1 md:grid-cols-3 border-y border-[#E6DDD0] divide-y md:divide-y-0 md:divide-x divide-[#E6DDD0] mb-10">
            <div class="p-6 space-y-2">
                <span class="font-mono text-[11px] text-[#8A4F35]">01</span>
                <h3 class="font-serif text-lg font-medium text-neutral-950">Temukan Pesanan</h3>
                <p class="text-xs text-neutral-600 font-light leading-relaxed">
                    Masukkan nomor pesanan dari email konfirmasi beserta email pemesan untuk verifikasi.
                </p>
            </div>
            <div class="p-6 space-y-2">
                <span class="font-mono text-[11px] text-[#8A4F35]">02</span>
                <h3 class="font-serif text-lg font-medium text-neutral-950">Pilih Varian &amp; Alasan</h3>
                <p class="text-xs text-neutral-600 font-light leading-relaxed">
                    Pilih produk yang ingin ditukar atau dikembalikan beserta catatan ukuran pengganti.
                </p>
            </div>
            <div class="p-6 space-y-2">
                <span class="font-mono text-[11px] text-[#8A4F35]">03</span>
                <h3 class="font-serif text-lg font-medium text-neutral-950">Tinjauan Tim Butik</h3>
                <p class="text-xs text-neutral-600 font-light leading-relaxed">
                    Tim MOZÉRA akan meninjau pengajuan dan mengirimkan instruksi pengiriman kembali.
                </p>
            </div>
        </div>
    @endif

    @if($order)
        <!-- Step 2: Order Detail & Return Form -->
        <div class="bg-white border border-[#E6DDD0] p-6 sm:p-8 space-y-6">
            <div class="pb-5 border-b border-[#E6DDD0] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <span class="text-[10px] text-neutral-500 font-mono uppercase tracking-[0.2em]">Pesanan Terverifikasi</span>
                    <h2 class="font-serif text-2xl sm:text-3xl font-medium text-neutral-950 mt-0.5">#{{ $order->order_number }}</h2>
                </div>
                <span class="inline-flex items-center px-3 py-1 text-[10px] uppercase tracking-[0.18em] font-semibold bg-[#F4F8F4] text-emerald-900 border border-emerald-300">
                    Siap Retur / Tukar
                </span>
            </div>

            <form action="{{ route('shop.returns.store') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->id }}">

                <!-- Select Item to return -->
                <div>
                    <label class="block text-[10px] font-semibold text-neutral-700 uppercase tracking-[0.2em] mb-2.5">
                        Pilih Busana yang Ingin Ditukar / Diretur *
                    </label>
                    <div class="space-y-2.5">
                        @foreach($order->items as $item)
                            <label class="relative flex items-center justify-between p-4 border border-[#E6DDD0] bg-[#FAF9F6] hover:border-neutral-950 cursor-pointer has-[:checked]:border-neutral-950 has-[:checked]:bg-white transition-colors text-xs">
                                <div class="flex items-center gap-3.5">
                                    <input
                                        type="radio"
                                        name="sku_id"
                                        value="{{ $item->sku_id }}"
                                        required
                                        class="w-4 h-4 accent-neutral-950 cursor-pointer"
                                    >
                                    <div>
                                        <p class="font-semibold text-neutral-950 text-sm">{{ $item->product_name }}</p>
                                        <p class="text-xs text-neutral-500 mt-0.5">
                                            Varian: <span class="text-neutral-800">{{ $item->variant_name }}</span> &bull; SKU: <span class="font-mono text-[11px]">{{ $item->sku_code }}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="font-semibold tabular-nums text-neutral-950">{{ \App\Modules\Shared\Money\Money::format($item->unit_price_idr) }}</span>
                                    <p class="text-[10px] text-neutral-500">Qty terbeli: {{ $item->quantity }} pcs</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.18em] font-semibold text-neutral-700 mb-1.5">Email Pemesan (Verifikasi) *</label>
                        <input
                            type="email"
                            name="customer_email"
                            value="{{ old('customer_email') }}"
                            placeholder="nama@email.com"
                            required
                            class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-[#D8CEBF] focus:bg-white focus:outline-none focus:border-neutral-950 text-neutral-950"
                        >
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.18em] font-semibold text-neutral-700 mb-1.5">Jumlah Barang Diretur *</label>
                        <input
                            type="number"
                            name="quantity"
                            value="1"
                            min="1"
                            max="10"
                            required
                            class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-[#D8CEBF] focus:bg-white focus:outline-none focus:border-neutral-950 font-semibold text-neutral-950"
                        >
                    </div>
                </div>

                <div class="text-xs">
                    <label class="block text-[10px] uppercase tracking-[0.18em] font-semibold text-neutral-700 mb-1.5">Alasan Penukaran / Retur *</label>
                    <select
                        name="reason"
                        required
                        class="w-full px-4 py-2.5 bg-[#FAF9F6] border border-[#D8CEBF] focus:bg-white focus:outline-none focus:border-neutral-950 text-xs font-medium text-neutral-950 cursor-pointer"
                    >
                        <option value="Tukar Ukuran (Size Mismatch)">Tukar Ukuran (Kebesaran / Kekecilan)</option>
                        <option value="Tukar Varian Warna">Ingin Tukar Varian Warna Lain</option>
                        <option value="Cacat Produksi / Jahitan">Cacat Produksi / Jahitan Kurang Rapi</option>
                        <option value="Barang Tidak Sesuai Pesanan">Barang Berbeda dari yang Dipesan</option>
                    </select>
                </div>

                <div class="text-xs">
                    <label class="block text-[10px] uppercase tracking-[0.18em] font-semibold text-neutral-700 mb-1.5">
                        Catatan Ukuran Pengganti / Detail Keluhan
                    </label>
                    <textarea
                        name="notes"
                        rows="3"
                        placeholder="Contoh: Tolong tukar dengan warna Sage Green ukuran All Size, produk belum pernah dicuci dan tag masih terpasang."
                        class="w-full px-4 py-3 bg-[#FAF9F6] border border-[#D8CEBF] focus:bg-white focus:outline-none focus:border-neutral-950 text-neutral-950 placeholder:text-neutral-400 leading-relaxed"
                    ></textarea>
                </div>

                <!-- Policy Notice -->
                <div class="p-4 border-l-2 border-[#BA805E] bg-[#FAF6F0] text-xs text-neutral-700 space-y-1">
                    <p class="text-[10px] uppercase tracking-[0.18em] font-semibold text-[#8A4F35]">Kebijakan Retur &amp; Penukaran</p>
                    <p class="text-[11px] text-neutral-600 font-light leading-relaxed">
                        Setiap pembelian berhak menukar ukuran dalam 7 hari setelah paket diterima. Pastikan busana belum dicuci dan hangtag masih terpasang utuh.
                    </p>
                </div>

                <button
                    type="submit"
                    class="w-full py-3.5 bg-neutral-950 hover:bg-[#BA805E] text-white font-semibold text-[11px] uppercase tracking-[0.2em] transition-colors cursor-pointer flex items-center justify-center gap-2"
                >
                    <span>Kirim Pengajuan Retur</span>
                    <span>&rarr;</span>
                </button>
            </form>
        </div>
    @elseif(request('order_number'))
        <div class="p-8 text-center bg-white border border-[#E6DDD0] max-w-lg mx-auto space-y-3">
            <span class="text-[10px] uppercase tracking-[0.24em] font-semibold text-[#8A4F35] block">Verifikasi Diperlukan</span>
            <h3 class="font-serif text-xl font-medium text-neutral-950">Cek Pesanan untuk Retur</h3>
            <p class="text-xs text-neutral-600 font-light leading-relaxed">
                Verifikasi email pemesan untuk menampilkan detail produk. Retur tersedia setelah paket berstatus diterima.
            </p>
            <div class="pt-2">
                <a href="{{ route('shop.tracking', ['order_number' => request('order_number')]) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-neutral-950 underline underline-offset-4 hover:text-[#BA805E]">
                    <span>Cek status perjalanan di Lacak Pesanan</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
