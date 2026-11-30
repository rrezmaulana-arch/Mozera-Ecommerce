@extends('layouts.shop')

@section('title', 'Bantuan Belanja — MOZÉRA')

@section('content')
<div class="mx-auto max-w-4xl px-5 py-12 sm:px-8 sm:py-16">
    <h1 class="font-serif text-5xl">Bantuan belanja</h1>
    <div class="mt-8 grid gap-3 sm:grid-cols-3">
        <a href="{{ route('shop.tracking') }}" class="border border-stone-300 p-4 font-medium hover:bg-stone-100">Lacak pesanan</a>
        <a href="{{ route('shop.returns') }}" class="border border-stone-300 p-4 font-medium hover:bg-stone-100">Ajukan retur</a>
        <a href="{{ route('shop.home') }}#fit-helper" class="border border-stone-300 p-4 font-medium hover:bg-stone-100">Panduan ukuran</a>
    </div>
    <section id="pengiriman" class="mt-12 scroll-mt-24 space-y-7">
        <h2 class="font-serif text-3xl">Pengiriman dan pembayaran</h2>
        <div>
            <h3 class="font-semibold">Berapa ongkos kirimnya?</h3>
            <p class="mt-1 text-neutral-600">Ongkos kirim dihitung otomatis sesuai provinsi tujuan dan pilihan kurir (JNE, SiCepat, J&amp;T) saat checkout. Belanja minimal <strong>Rp500.000</strong> otomatis mendapatkan <strong>Gratis Ongkir</strong> seluruh Indonesia.</p>
        </div>
        <div>
            <h3 class="font-semibold">Bagaimana cara kerja Poin Loyalitas?</h3>
            <p class="mt-1 text-neutral-600">Setiap transaksi lunas otomatis menghasilkan <strong>1 poin per Rp10.000</strong>. Saat belanja berikutnya, masukkan email dan nomor HP terdaftar di halaman checkout untuk menukar poin (1 poin = Rp1.000, maks. 50% subtotal).</p>
        </div>
        <div>
            <h3 class="font-semibold">Bagaimana jika ukuran atau warna sedang habis?</h3>
            <p class="mt-1 text-neutral-600">Daftarkan nama dan email Anda pada form <strong>Waitlist Restock</strong> di halaman produk yang habis agar langsung mendapat kabar melalui email begitu stok tersedia kembali.</p>
        </div>
        <div>
            <h3 class="font-semibold">Bagaimana cara membayar?</h3>
            <p class="mt-1 text-neutral-600">Metode yang tersedia ditampilkan di halaman pembayaran setelah checkout. Simpan nomor pesanan untuk mengecek status pembayaran dan pengiriman.</p>
        </div>
        <div>
            <h3 class="font-semibold">Kapan nomor resi muncul?</h3>
            <p class="mt-1 text-neutral-600">Nomor resi tampil di Lacak Pesanan setelah pengiriman dicatat oleh tim toko.</p>
        </div>
        <div>
            <h3 class="font-semibold">Bagaimana mengajukan retur atau penukaran?</h3>
            <p class="mt-1 text-neutral-600">Siapkan nomor pesanan dan email pemesan. Untuk pesanan yang sudah diterima, pilih produk dan isi alasan pengajuan. Tim toko akan meninjau permintaan Anda.</p>
        </div>
    </section>
</div>
@endsection
