@extends('layouts.shop')

@section('title', $product->name . ' — MOZÉRA')
@section('meta_description', Str::limit(strip_tags($product->description ?: $product->name . ' koleksi modest outerwear MOZÉRA.'), 155))
@section('og_type', 'product')
@section('og_image', url($product->primary_image))

@push('head')
@php
    $approvedReviews = $product->reviews ?? collect();
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'image' => collect($product->all_images)->map(fn ($img) => url($img))->values()->all(),
        'description' => strip_tags($product->description ?? ''),
        'brand' => ['@type' => 'Brand', 'name' => 'MOZÉRA'],
        'offers' => $product->skus->map(fn ($sku) => [
            '@type' => 'Offer',
            'sku' => $sku->sku_code,
            'price' => $sku->price_idr,
            'priceCurrency' => 'IDR',
            'url' => route('shop.product', ['slug' => $product->slug, 'variant' => $sku->sku_code]),
            'availability' => 'https://schema.org/' . (($skuStock[$sku->id] ?? 0) > 0 ? ($product->is_preorder ? 'PreOrder' : 'InStock') : 'OutOfStock'),
        ])->values(),
    ];
    if ($approvedReviews->isNotEmpty()) {
        $schema['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => round((float) $approvedReviews->avg('rating'), 1),
            'reviewCount' => $approvedReviews->count(),
        ];
        $schema['review'] = $approvedReviews->take(5)->map(fn ($rev) => [
            '@type' => 'Review',
            'author' => ['@type' => 'Person', 'name' => $rev->customer_name],
            'reviewRating' => ['@type' => 'Rating', 'ratingValue' => $rev->rating, 'bestRating' => 5],
            'reviewBody' => $rev->comment,
        ])->values()->all();
    }
    $breadcrumbItems = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('shop.home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Koleksi', 'item' => route('shop.catalog')],
    ];
    if ($product->series) {
        $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $product->series->name, 'item' => route('shop.catalog', ['series' => $product->series->code])];
        $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => 4, 'name' => $product->name, 'item' => route('shop.product', $product->slug)];
    } else {
        $breadcrumbItems[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $product->name, 'item' => route('shop.product', $product->slug)];
    }
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $breadcrumbItems,
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 pb-28 sm:pb-20">
    <!-- Breadcrumb (Clean & Minimalist) -->
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-neutral-400 mb-6 sm:mb-8 font-light">
        <a href="{{ route('shop.home') }}" class="hover:text-neutral-900 transition-colors">Beranda</a>
        <span class="text-neutral-300">/</span>
        <a href="{{ route('shop.catalog') }}" class="hover:text-neutral-900 transition-colors">Koleksi</a>
        @if($product->series)
            <span class="text-neutral-300">/</span>
            <a href="{{ route('shop.catalog', ['series' => $product->series->code]) }}" class="hover:text-neutral-900 transition-colors">{{ $product->series->name }}</a>
        @endif
        <span class="text-neutral-300">/</span>
        <span class="text-neutral-900 font-medium truncate max-w-[200px] sm:max-w-none">{{ $product->name }}</span>
    </nav>

    <!-- SECTION 1: PRIMARY PURCHASE GRID (Perfect Viewport Balance) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-start">
        
        <!-- Left: Image Gallery (Col 5 - Sticky on Desktop, zero empty space when scrolling) -->
        <div class="lg:col-span-5 space-y-4 lg:sticky lg:top-24 self-start">
            <!-- Main Showcase Frame -->
            <div class="relative w-full aspect-[4/5] max-h-[520px] bg-gradient-to-b from-[#EFE7DB] to-[#F7F3EC] overflow-hidden flex flex-col items-center justify-end p-4 group">
                <!-- Top Badge: Series or Category -->
                <div class="absolute top-4 left-4 z-10 px-3 py-1 bg-white/95">
                    <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-neutral-800">
                        {{ $product->category === 'outerwear' ? 'Kimono Outerwear' : ucfirst($product->category) }}
                    </span>
                </div>

                <!-- Realistic Floor Contact Shadow for Model -->
                <div class="w-36 sm:w-44 h-3.5 bg-neutral-950/15 rounded-full filter blur-[3px] absolute bottom-4 pointer-events-none"></div>

                <!-- Main Product Cutout Image (Click to Zoom Lightbox) -->
                <div class="relative w-full h-[320px] sm:h-[400px] flex items-end justify-center z-1 cursor-zoom-in" onclick="openProductLightbox()">
                    <img 
                        id="main-image" 
                        src="{{ $product->primary_image }}" 
                        alt="{{ $product->name }}" 
                        class="h-full w-auto max-w-full object-contain filter drop-shadow-sm transition-all duration-300 select-none group-hover:scale-[1.02]"
                    >
                </div>

                <!-- Zoom Hint -->
                <button type="button" onclick="openProductLightbox()" class="absolute bottom-3 right-3 z-10 hidden sm:flex items-center gap-1.5 px-3 py-1 bg-white/90 text-[10px] uppercase tracking-wider text-neutral-700 hover:text-neutral-950 cursor-pointer">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                    <span>Perbesar</span>
                </button>
            </div>

            <!-- Thumbnail Carousel (If Multiple Images) -->
            @if(count($product->all_images) > 1)
                <div class="flex gap-2.5 overflow-x-auto pb-1 justify-center custom-scrollbar">
                    @foreach($product->all_images as $idx => $img)
                        <button 
                            type="button" 
                            onclick="switchGalleryImage(this, '{{ $img }}')" 
                            class="gallery-thumb-btn w-16 h-20 overflow-hidden border {{ $idx === 0 ? 'border-neutral-950' : 'border-[#E6DDD0] hover:border-neutral-500' }} flex-shrink-0 transition-colors focus:outline-none bg-[#EFE7DB]/60 p-1 flex items-center justify-center cursor-pointer"
                        >
                            <img src="{{ $img }}" alt="{{ $product->name }} view {{ $idx + 1 }}" class="w-full h-full object-contain">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right: Product Purchase Information (Col 7 - Compact & High Conversion) -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Header: Series, Name, Rating & Price -->
            <div class="space-y-3 pb-5 border-b border-[#E6DDD0]">
                <div class="flex items-center justify-between">
                    @if($product->series)
                        <span class="inline-block text-[10px] uppercase tracking-[0.26em] text-[#8A4F35] font-semibold">
                            {{ $product->series->name }}
                        </span>
                    @else
                        <span class="inline-block text-[10px] uppercase tracking-[0.26em] text-[#8A4F35] font-semibold">
                            Koleksi Atasan Modest
                        </span>
                    @endif
                </div>

                <!-- Product Name (Exquisite Serif) -->
                <h1 class="font-serif text-3xl sm:text-4xl font-medium text-neutral-950 leading-tight tracking-tight">
                    {{ $product->name }}
                </h1>

                <!-- Price Row -->
                <div class="pt-1 flex items-baseline gap-3">
                    <span id="display-price" class="font-sans tabular-nums text-2xl sm:text-3xl font-semibold text-neutral-950 tracking-tight">
                        {{ \App\Modules\Shared\Money\Money::format($product->min_price) }}
                    </span>
                    @if($product->min_price !== $product->max_price)
                        <span class="text-xs text-neutral-500 font-normal">
                            s/d {{ \App\Modules\Shared\Money\Money::format($product->max_price) }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Ready Stock or Pre-Order Editorial Status Notice -->
            <div>
                @if($product->is_preorder)
                    <div class="border-l-2 border-[#BA805E] bg-[#FAF6F0] px-4 py-2.5 text-xs text-neutral-800">
                        <strong class="uppercase tracking-[0.14em] text-[10px] text-[#8A4F35] mr-1.5">Pre-Order</strong>
                        Estimasi penjahitan butik {{ $product->preorder_lead_days }} hari kerja
                    </div>
                @else
                    <div class="border-l-2 border-emerald-700 bg-[#F4F8F4] px-4 py-2.5 text-xs text-neutral-800">
                        <strong class="uppercase tracking-[0.14em] text-[10px] text-emerald-800 mr-1.5">Ready Stock</strong>
                        Cek ketersediaan warna dan ukuran di bawah.
                    </div>
                @endif
            </div>

            <!-- Add to Cart & Variant Selection Form -->
            <form action="{{ route('shop.cart.add') }}" method="POST" id="pdp-form" class="space-y-6 pt-1">
                @csrf

                <!-- Variant Selector (Sharp Editorial Swatch Grid) -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="text-[10px] font-semibold uppercase tracking-[0.2em] text-neutral-800 flex items-center gap-1.5">
                            <span>Pilih Varian Busana</span>
                            <span class="text-neutral-400 font-normal">({{ $product->skus->count() }} pilihan)</span>
                        </label>
                        <span id="stock-feedback" class="text-xs text-neutral-500 font-medium"></span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($product->skus as $index => $sku)
                            @php 
                                $stock = $skuStock[$sku->id] ?? 0;
                                $colorHex = str_contains(strtolower($sku->color ?? ''), 'sage') ? '#8A9A86' : (str_contains(strtolower($sku->color ?? ''), 'terra') ? '#C46D5E' : (str_contains(strtolower($sku->color ?? ''), 'navy') ? '#2C3E50' : (str_contains(strtolower($sku->color ?? ''), 'linen') ? '#D9CBB8' : (str_contains(strtolower($sku->color ?? ''), 'pink') ? '#D4A5A5' : '#D0A38B'))));
                            @endphp
                            <label class="variant-card relative flex items-center justify-between p-3.5 border transition-colors cursor-pointer group {{ $sku->id === $selectedSku->id ? 'border-neutral-950 bg-neutral-950 text-white' : 'border-[#E6DDD0] bg-white hover:border-neutral-900 text-neutral-900' }}">
                                <input 
                                    type="radio" 
                                    name="sku_id" 
                                    value="{{ $sku->id }}"
                                    data-price="{{ $sku->price_idr }}"
                                    data-formatted-price="{{ \App\Modules\Shared\Money\Money::format($sku->price_idr) }}"
                                    data-stock="{{ $stock }}"
                                    data-sku="{{ $sku->sku_code }}"
                                    onchange="onSelectSku(this)"
                                    class="sr-only" 
                                    required 
                                    {{ $sku->id === $selectedSku->id ? 'checked' : '' }}
                                >
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-3 h-3 rounded-full border border-white/40 flex-shrink-0" style="background-color: {{ $colorHex }}"></span>
                                        <p class="text-xs font-semibold leading-tight">{{ $sku->name }}</p>
                                    </div>
                                    <p class="text-[10px] pl-5.5 variant-meta opacity-75">
                                        {{ $sku->color }} &bull; Ukuran {{ $sku->size }}
                                    </p>
                                </div>
                                <div class="text-right flex-shrink-0 ml-2">
                                    <span class="variant-stock-tag text-[9px] uppercase tracking-wider font-semibold px-2 py-0.5 {{ $sku->id === $selectedSku->id ? 'bg-white/15 text-white' : ($stock > 5 ? 'text-emerald-800 bg-emerald-50' : ($stock > 0 ? 'text-amber-800 bg-amber-50' : 'text-rose-800 bg-rose-50')) }}">
                                        {{ $stock > 0 ? "Stok {$stock}" : 'Habis' }}
                                    </span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Quantity & Add to Cart Controls -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                    <!-- Sharp Editorial Stepper Quantity -->
                    <div class="flex items-center justify-between sm:justify-start border border-[#D8CEBF] bg-white shrink-0">
                        <button 
                            type="button" 
                            onclick="stepQty(-1)" 
                            class="w-11 h-12 hover:bg-[#FAF6F0] flex items-center justify-center text-neutral-800 font-medium transition-colors cursor-pointer select-none"
                            aria-label="Kurangi kuantitas"
                        >
                            &minus;
                        </button>
                        <input 
                            type="number" 
                            id="qty-input" 
                            name="quantity" 
                            value="1" 
                            min="1" 
                            max="10" 
                            class="w-11 text-center text-xs font-semibold tabular-nums bg-transparent border-x border-[#E6DDD0] focus:outline-none focus:ring-0 text-neutral-900"
                            readonly
                        >
                        <button 
                            type="button" 
                            onclick="stepQty(1)" 
                            class="w-11 h-12 hover:bg-[#FAF6F0] flex items-center justify-center text-neutral-800 font-medium transition-colors cursor-pointer select-none"
                            aria-label="Tambah kuantitas"
                        >
                            &#43;
                        </button>
                    </div>

                    <!-- Main Add to Cart Button + Wishlist -->
                    <div class="flex-1 flex items-center gap-2.5">
                        <button 
                            type="submit" 
                            id="submit-btn" 
                            class="flex-1 h-12 px-6 bg-neutral-950 hover:bg-[#BA805E] text-white font-semibold text-[11px] uppercase tracking-[0.2em] transition-colors flex items-center justify-center gap-2 cursor-pointer"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            <span>Masukkan Keranjang</span>
                        </button>
                        <button
                            type="button"
                            data-wishlist-slug="{{ $product->slug }}"
                            onclick="toggleWishlistItem({ slug: '{{ $product->slug }}', name: @js($product->name), price: '{{ \App\Modules\Shared\Money\Money::format($product->min_price) }}', image: '{{ $product->primary_image }}', url: '{{ route('shop.product', $product->slug) }}' })"
                            aria-label="Simpan ke Wishlist"
                            title="Simpan ke Wishlist"
                            class="w-12 h-12 shrink-0 border border-[#D8CEBF] bg-white hover:border-[#BA805E] text-neutral-700 hover:text-[#BA805E] flex items-center justify-center transition-colors cursor-pointer"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                        </button>
                    </div>
                </div>
            </form>

            <!-- Out-of-Stock Waitlist Form (Automatically shown when selected SKU stock <= 0) -->
            <div id="waitlist-box" class="hidden border border-[#DFD2C0] bg-[#FAF6F0] p-5 space-y-3">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#8A4F35]">Stok Varian Sedang Habis</p>
                    <h3 class="font-serif text-lg font-medium text-neutral-950">Kabari Saya Saat Restock</h3>
                    <p class="text-xs text-neutral-600 mt-0.5">Tinggalkan nama dan email Anda agar langsung dikabari saat varian ini tersedia kembali.</p>
                </div>
                <form action="{{ route('shop.product.waitlist', $product->slug) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs">
                    @csrf
                    <input type="hidden" name="sku_id" id="waitlist-sku-id" value="{{ $selectedSku->id }}">
                    <input type="text" name="name" required placeholder="Nama Anda *" class="px-3 py-2.5 bg-white border border-[#D8CEBF] text-neutral-900 focus:border-neutral-950 focus:outline-none">
                    <input type="email" name="email" required placeholder="Email aktif *" class="px-3 py-2.5 bg-white border border-[#D8CEBF] text-neutral-900 focus:border-neutral-950 focus:outline-none">
                    <button type="submit" class="px-4 py-2.5 bg-[#BA805E] hover:bg-neutral-950 text-white font-semibold uppercase tracking-[0.16em] text-[11px] transition-colors cursor-pointer">
                        Daftar Waitlist
                    </button>
                </form>
            </div>

        </div>
    </div>

    <!-- SECTION 2: EDITORIAL LOWER SECTION (Fit Concierge & Specifications) -->
    <div class="mt-14 sm:mt-18 pt-10 sm:pt-14 border-t border-[#E6DDD0]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            
            <!-- Left: Panduan ukuran & Fit Concierge (Col 6) -->
            <div class="lg:col-span-6 space-y-4">
                @if($product->length_cm || !empty($product->size_chart))
                    <div class="border border-[#E6DDD0] p-5 sm:p-6 bg-[#FAF6F0]/70 space-y-5">
                        <div class="flex items-center justify-between gap-3 border-b border-[#E6DDD0] pb-4">
                            <div>
                                <span class="text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8A4F35] block">Fit Concierge</span>
                                <h3 class="font-serif text-xl font-medium text-neutral-950 mt-0.5">Panduan Ukuran &amp; Jatuh Baju</h3>
                            </div>
                            @if($product->length_cm)
                                <div class="text-right">
                                    <span class="text-[10px] uppercase tracking-wider text-neutral-500 block">Panjang</span>
                                    <strong class="text-sm font-semibold tabular-nums text-neutral-950">{{ $product->length_cm }} cm</strong>
                                </div>
                            @endif
                        </div>

                        @if(!empty($product->size_chart))
                            <div class="space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-[11px]">
                                    <span class="uppercase tracking-[0.14em] font-semibold text-neutral-700">Tabel Ukuran (cm)</span>
                                    <label class="inline-flex items-center gap-1.5 text-neutral-600">
                                        <span>Lingkar dada:</span>
                                        <input type="number" id="chest-input" min="70" max="150" placeholder="mis. 96" oninput="recommendSizeByChest(this.value)"
                                            class="w-20 border border-[#D8CEBF] bg-white px-2 py-1 text-xs font-semibold text-neutral-900 focus:border-neutral-950 focus:outline-none">
                                        <span>cm</span>
                                    </label>
                                </div>
                                <div class="overflow-x-auto border border-[#E6DDD0] bg-white">
                                    <table class="w-full text-left text-xs">
                                        <thead class="bg-[#FAF6F0] text-[10px] uppercase tracking-[0.14em] text-neutral-500 border-b border-[#E6DDD0]">
                                            <tr>
                                                <th class="px-3 py-2.5 font-semibold">Ukuran</th>
                                                <th class="px-3 py-2.5 font-semibold">Lingkar Dada</th>
                                                <th class="px-3 py-2.5 font-semibold">Panjang</th>
                                                <th class="px-3 py-2.5 font-semibold">Lengan</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#EAE1D5]/70">
                                            @foreach($product->size_chart as $row)
                                                <tr class="size-chart-row transition-colors" data-size="{{ $row['size'] }}" data-chest="{{ $row['chest'] ?? '' }}">
                                                    <td class="px-3 py-2.5 font-semibold text-neutral-950">{{ $row['size'] }}</td>
                                                    <td class="px-3 py-2.5 text-neutral-600 tabular-nums">{{ !empty($row['chest']) ? $row['chest'] . ' cm' : '—' }}</td>
                                                    <td class="px-3 py-2.5 text-neutral-600 tabular-nums">{{ !empty($row['length']) ? $row['length'] . ' cm' : '—' }}</td>
                                                    <td class="px-3 py-2.5 text-neutral-600 tabular-nums">{{ !empty($row['sleeve']) ? $row['sleeve'] . ' cm' : '—' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <p id="chest-rec-text" class="hidden text-[11px] font-semibold text-[#8A4F35]"></p>
                            </div>
                        @endif

                        @if($product->length_cm)
                            <div class="space-y-3 pt-1">
                                <p class="text-[11px] sm:text-xs text-neutral-600 leading-relaxed font-light">
                                    Panduan panjang busana: pilih tinggi badan Anda untuk melihat estimasi jatuhnya baju pada postur tubuh.
                                </p>

                                <!-- Height Selector Buttons (Sharp Editorial) -->
                                <div class="grid grid-cols-4 gap-1.5 sm:gap-2 text-center text-xs">
                                    <button type="button" onclick="calculateFit(this, 152)" class="fit-btn py-2 sm:py-2.5 px-1 border border-[#D8CEBF] bg-white hover:border-neutral-950 text-[10px] sm:text-[11px] font-medium transition-colors cursor-pointer">150–155 cm</button>
                                    <button type="button" onclick="calculateFit(this, 158)" class="fit-btn py-2 sm:py-2.5 px-1 border border-[#D8CEBF] bg-white hover:border-neutral-950 text-[10px] sm:text-[11px] font-medium transition-colors cursor-pointer">156–160 cm</button>
                                    <button type="button" onclick="calculateFit(this, 163)" class="fit-btn py-2 sm:py-2.5 px-1 border border-[#D8CEBF] bg-white hover:border-neutral-950 text-[10px] sm:text-[11px] font-medium transition-colors cursor-pointer">161–165 cm</button>
                                    <button type="button" onclick="calculateFit(this, 168)" class="fit-btn py-2 sm:py-2.5 px-1 border border-[#D8CEBF] bg-white hover:border-neutral-950 text-[10px] sm:text-[11px] font-medium transition-colors cursor-pointer">166–170+ cm</button>
                                </div>

                                <!-- Dynamic Fit Output -->
                                <div id="fit-result-card" class="p-3.5 bg-white border-l-2 border-[#BA805E] text-xs space-y-1">
                                    <p class="font-semibold text-[#8A4F35] text-[10px] uppercase tracking-[0.16em]">Estimasi Jatuh Baju</p>
                                    <p id="fit-description" class="text-neutral-700 leading-relaxed font-light text-[11px] sm:text-xs">
                                        Silakan pilih salah satu rentang tinggi badan Anda di atas.
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="border border-[#E6DDD0] p-6 bg-[#FAF6F0]/70 space-y-2">
                        <span class="text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8A4F35] block">MOZÉRA Atelier</span>
                        <h3 class="font-serif text-xl font-medium text-neutral-950">Garansi Kualitas Butik</h3>
                        <p class="text-xs text-neutral-600 leading-relaxed font-light">
                            Seluruh koleksi atasan dan outerwear kami dirancang dengan proporsi santun yang nyaman untuk beragam postur tubuh wanita Indonesia.
                        </p>
                    </div>
                @endif
            </div>

            <!-- Right: Hairline Editorial Accordions (Col 6) -->
            <div class="lg:col-span-6 divide-y divide-[#E6DDD0] border-y border-[#E6DDD0] text-xs">
                <details class="group py-4" open>
                    <summary class="text-[11px] font-semibold uppercase tracking-[0.18em] text-neutral-950 cursor-pointer flex items-center justify-between list-none">
                        <span>Deskripsi dan Karakteristik</span>
                        <span class="transition-transform group-open:rotate-180 text-neutral-400 font-mono">&darr;</span>
                    </summary>
                    <p class="text-neutral-600 leading-relaxed font-light pt-3 text-xs sm:text-sm">
                        {{ $product->description }}
                    </p>
                </details>

                <details class="group py-4" open>
                    <summary class="text-[11px] font-semibold uppercase tracking-[0.18em] text-neutral-950 cursor-pointer flex items-center justify-between list-none">
                        <span>Material dan Komposisi</span>
                        <span class="transition-transform group-open:rotate-180 text-neutral-400 font-mono">&darr;</span>
                    </summary>
                    <p class="text-neutral-600 font-light pt-3 text-xs sm:text-sm leading-relaxed">
                        {{ $product->material }}
                    </p>
                </details>

                @if($product->care_instructions)
                    <details class="group py-4">
                        <summary class="text-[11px] font-semibold uppercase tracking-[0.18em] text-neutral-950 cursor-pointer flex items-center justify-between list-none">
                            <span>Instruksi Perawatan Butik</span>
                            <span class="transition-transform group-open:rotate-180 text-neutral-400 font-mono">&darr;</span>
                        </summary>
                        <p class="text-neutral-600 leading-relaxed font-light pt-3 text-xs sm:text-sm">
                            {{ $product->care_instructions }}
                        </p>
                    </details>
                @endif

                <details class="group py-4">
                    <summary class="text-[11px] font-semibold uppercase tracking-[0.18em] text-neutral-950 cursor-pointer flex items-center justify-between list-none">
                        <span>Pengiriman &amp; Penukaran Ukuran</span>
                        <span class="transition-transform group-open:rotate-180 text-neutral-400 font-mono">&darr;</span>
                    </summary>
                    <div class="text-neutral-600 leading-relaxed font-light pt-3 text-xs sm:text-sm space-y-1.5">
                        <p>&bull; <strong>Gratis Ongkir:</strong> Otomatis untuk pesanan minimal Rp500.000.</p>
                        <p>&bull; <strong>Retur &amp; Tukar Ukuran:</strong> Ajukan penukaran dari halaman Retur dalam 7 hari setelah paket diterima.</p>
                    </div>
                </details>
            </div>
        </div>
    </div>

    <!-- SECTION 3: ULASAN PEMBELI & PROPORSI TINGGI BADAN -->
    @php
        $reviews = $product->reviews ?? collect();
        $avgRating = $reviews->count() ? round($reviews->avg('rating'), 1) : null;
    @endphp
    <section id="ulasan" class="mt-14 pt-12 border-t border-neutral-200/80 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-[10px] uppercase tracking-[0.26em] font-semibold text-[#BA805E]">Ulasan Pemakai</span>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-neutral-950 mt-1">
                    Pengalaman &amp; Jatuh Baju Nyata
                </h2>
                @if($avgRating)
                    <p class="text-xs text-neutral-600 mt-1">
                        <strong class="text-neutral-950">{{ $avgRating }} / 5.0</strong> dari {{ $reviews->count() }} ulasan pembeli
                    </p>
                @endif
            </div>
            <details class="group">
                <summary class="inline-flex items-center gap-2 border border-neutral-950 px-5 py-2.5 text-[11px] font-semibold uppercase tracking-[0.16em] text-neutral-950 hover:bg-neutral-950 hover:text-white transition-colors cursor-pointer list-none">
                    <span>Tulis Ulasan</span>
                </summary>
                <form action="{{ route('shop.product.reviews.store', $product->slug) }}" method="POST" class="mt-4 border border-[#EAE1D5] bg-[#FAF8F5] p-5 space-y-3 text-xs max-w-xl">
                    @csrf
                    <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" name="customer_name" required placeholder="Nama Anda *" class="px-3 py-2 bg-white border border-[#D8CEBF] focus:border-neutral-950 focus:outline-none">
                        <input type="email" name="customer_email" required placeholder="Email Anda *" class="px-3 py-2 bg-white border border-[#D8CEBF] focus:border-neutral-950 focus:outline-none">
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        <select name="rating" class="px-2.5 py-2 bg-white border border-[#D8CEBF] focus:border-neutral-950 focus:outline-none">
                            <option value="5">★★★★★ (5)</option>
                            <option value="4">★★★★ (4)</option>
                            <option value="3">★★★ (3)</option>
                            <option value="2">★★ (2)</option>
                            <option value="1">★ (1)</option>
                        </select>
                        <input type="number" name="reviewer_height_cm" min="135" max="200" placeholder="Tinggi (cm)" class="px-2.5 py-2 bg-white border border-[#D8CEBF] focus:border-neutral-950 focus:outline-none">
                        <input type="text" name="size_worn" placeholder="Ukuran (All Size)" class="px-2.5 py-2 bg-white border border-[#D8CEBF] focus:border-neutral-950 focus:outline-none">
                        <select name="fit_feedback" class="px-2.5 py-2 bg-white border border-[#D8CEBF] focus:border-neutral-950 focus:outline-none">
                            <option value="pas">Jatuh Pas</option>
                            <option value="agak_panjang">Agak Panjang</option>
                            <option value="agak_pendek">Agak Pendek</option>
                        </select>
                    </div>
                    <input type="text" name="order_number" placeholder="Nomor pesanan (opsional, untuk lencana Terverifikasi)" class="w-full px-3 py-2 bg-white border border-[#D8CEBF] font-mono focus:border-neutral-950 focus:outline-none">
                    <textarea name="comment" rows="3" required minlength="10" placeholder="Ceritakan bahan, kenyamanan, dan jatuhnya baju pada postur Anda..." class="w-full px-3 py-2 bg-white border border-[#D8CEBF] focus:border-neutral-950 focus:outline-none"></textarea>
                    <button type="submit" class="px-6 py-2.5 bg-neutral-950 hover:bg-[#BA805E] text-white font-semibold uppercase tracking-[0.16em] text-[11px] cursor-pointer">
                        Kirim Ulasan
                    </button>
                </form>
            </details>
        </div>

        @if($reviews->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($reviews as $rev)
                    <article class="border-t border-[#E6DDD0] pt-5 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-neutral-950">{{ $rev->customer_name }}</span>
                                @if($rev->is_verified)
                                    <span class="border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-800">Terverifikasi</span>
                                @endif
                            </div>
                            <span class="text-xs tracking-wider text-[#BA805E]" aria-label="Rating {{ $rev->rating }} dari 5">
                                {{ str_repeat('★', $rev->rating) }}{{ str_repeat('☆', 5 - $rev->rating) }}
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 text-[11px] text-neutral-500">
                            @if($rev->reviewer_height_cm)
                                <span class="bg-[#F4EFE8] px-2.5 py-0.5 text-neutral-700">Tinggi {{ $rev->reviewer_height_cm }} cm</span>
                            @endif
                            @if($rev->size_worn)
                                <span class="bg-[#F4EFE8] px-2.5 py-0.5 text-neutral-700">Pakai {{ $rev->size_worn }}</span>
                            @endif
                            <span class="bg-[#F4EFE8] px-2.5 py-0.5 text-[#8A4F35]">{{ $rev->fitLabel() }}</span>
                        </div>
                        <p class="text-xs sm:text-sm text-neutral-700 font-light leading-relaxed">{{ $rev->comment }}</p>
                    </article>
                @endforeach
            </div>
        @else
            <p class="text-xs text-neutral-500">Belum ada ulasan untuk produk ini. Jadilah yang pertama berbagi pengalaman Anda.</p>
        @endif
    </section>

    <!-- SECTION 4: RELATED PRODUCTS ("Lengkapi Tampilan") -->
    @if(isset($relatedProducts) && $relatedProducts->isNotEmpty())
    <section aria-label="Produk serupa" class="mt-16 pt-12 border-t border-neutral-200/80 space-y-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <span class="text-[10px] uppercase tracking-[0.26em] font-semibold text-[#BA805E]">Rekomendasi Serupa</span>
                <h2 class="font-serif text-2xl sm:text-3xl font-medium text-neutral-950 mt-1">Lengkapi Tampilan Anda</h2>
            </div>
            <a href="{{ route('shop.catalog') }}" class="text-xs font-semibold uppercase tracking-wider underline underline-offset-4 hover:text-[#BA805E]">Semua Koleksi</a>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $rel)
                <a href="{{ route('shop.product', $rel->slug) }}" class="group block">
                    <div class="aspect-[3/4] bg-gradient-to-b from-[#EFE7DB] to-[#F7F3EC] flex items-end justify-center pt-6 px-3 overflow-hidden">
                        <img src="{{ $rel->primary_image }}" alt="{{ $rel->name }}" loading="lazy" class="h-[92%] w-auto max-w-full object-contain object-bottom group-hover:scale-[1.04] transition-transform duration-500">
                    </div>
                    <div class="pt-3 space-y-1">
                        <h3 class="font-serif text-base font-medium text-neutral-950 group-hover:text-[#BA805E] transition-colors line-clamp-2">{{ $rel->name }}</h3>
                        <p class="text-xs font-medium tabular-nums text-neutral-700">{{ \App\Modules\Shared\Money\Money::format($rel->min_price) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endif
</div>

<!-- Product Image Zoom Lightbox -->
<div id="product-lightbox" onclick="if(event.target===this) closeProductLightbox()" class="hidden fixed inset-0 z-50 bg-black/85 backdrop-blur-sm flex items-center justify-center p-4 sm:p-8">
    <button type="button" onclick="closeProductLightbox()" aria-label="Tutup perbesar foto" class="absolute top-5 right-5 text-white/80 hover:text-white text-3xl leading-none cursor-pointer">&times;</button>
    <img id="lightbox-img" src="" alt="{{ $product->name }}" class="max-h-[88vh] max-w-[92vw] object-contain bg-[#F6F1E9] p-4">
</div>

<!-- Mobile Sticky Bottom Floating Add-to-Cart Bar -->
<div class="sm:hidden fixed bottom-0 inset-x-0 bg-[#FAF9F6]/95 backdrop-blur-md border-t border-[#E6DDD0] px-4 py-3 z-40 flex items-center justify-between">
    <div class="flex items-center gap-2.5 min-w-0">
        <div class="w-10 h-10 bg-[#EFE7DB] border border-[#E6DDD0] overflow-hidden flex-shrink-0 flex items-center justify-center p-0.5">
            <img src="{{ $product->primary_image }}" alt="{{ $product->name }}" class="w-full h-full object-contain">
        </div>
        <div class="min-w-0">
            <h4 class="text-[11px] font-semibold text-neutral-950 truncate leading-tight">{{ $product->name }}</h4>
            <span id="mobile-price" class="font-semibold text-neutral-950 text-xs tabular-nums">
                {{ \App\Modules\Shared\Money\Money::format($product->min_price) }}
            </span>
        </div>
    </div>
    <button 
        type="button" 
        onclick="document.getElementById('pdp-form').submit()" 
        class="px-5 py-2.5 bg-neutral-950 hover:bg-[#BA805E] text-white font-semibold text-[11px] uppercase tracking-[0.16em] flex-shrink-0 flex items-center gap-1.5 transition-colors cursor-pointer"
    >
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        <span>+ Keranjang</span>
    </button>
</div>

<script>
    function openProductLightbox() {
        const mainImg = document.getElementById('main-image');
        const lb = document.getElementById('product-lightbox');
        const lbImg = document.getElementById('lightbox-img');
        if (mainImg && lb && lbImg) {
            lbImg.src = mainImg.src;
            lb.classList.remove('hidden');
        }
    }
    function closeProductLightbox() {
        document.getElementById('product-lightbox')?.classList.add('hidden');
    }
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeProductLightbox(); });

    function switchGalleryImage(btn, imgSrc) {
        document.getElementById('main-image').src = imgSrc;
        document.querySelectorAll('.gallery-thumb-btn').forEach(b => {
            b.classList.remove('border-neutral-950');
            b.classList.add('border-[#E6DDD0]');
        });
        btn.classList.remove('border-[#E6DDD0]');
        btn.classList.add('border-neutral-950');
    }

    function stepQty(delta) {
        const input = document.getElementById('qty-input');
        if (!input) return;
        let current = parseInt(input.value) || 1;
        current = Math.max(1, Math.min(10, current + delta));
        input.value = current;
    }

    function onSelectSku(input) {
        const formattedPrice = input.getAttribute('data-formatted-price');
        const stock = parseInt(input.getAttribute('data-stock'));

        document.getElementById('display-price').innerText = formattedPrice;
        const mobilePrice = document.getElementById('mobile-price');
        if (mobilePrice) mobilePrice.innerText = formattedPrice;

        const stockFeedback = document.getElementById('stock-feedback');
        const submitBtn = document.getElementById('submit-btn');

        // Update active visual styles on variant cards
        document.querySelectorAll('.variant-card').forEach(card => {
            const radio = card.querySelector('input[type="radio"]');
            const tag = card.querySelector('.variant-stock-tag');
            if (radio && radio.checked) {
                card.classList.add('border-neutral-950', 'bg-neutral-950', 'text-white');
                card.classList.remove('border-[#E6DDD0]', 'bg-white', 'text-neutral-900');
                if (tag) {
                    tag.className = 'variant-stock-tag text-[9px] uppercase tracking-wider font-semibold px-2 py-0.5 bg-white/15 text-white';
                }
            } else {
                card.classList.remove('border-neutral-950', 'bg-neutral-950', 'text-white');
                card.classList.add('border-[#E6DDD0]', 'bg-white', 'text-neutral-900');
                if (tag) {
                    const s = parseInt(radio.getAttribute('data-stock')) || 0;
                    tag.className = 'variant-stock-tag text-[9px] uppercase tracking-wider font-semibold px-2 py-0.5 ' + 
                        (s > 5 ? 'text-emerald-800 bg-emerald-50' : (s > 0 ? 'text-amber-800 bg-amber-50' : 'text-rose-800 bg-rose-50'));
                }
            }
        });

        const waitlistBox = document.getElementById('waitlist-box');
        const waitlistSku = document.getElementById('waitlist-sku-id');
        if (waitlistSku) waitlistSku.value = input.value;

        if (stock <= 0) {
            stockFeedback.innerHTML = `<span class="text-rose-600 font-bold">Stok varian ini habis</span>`;
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            submitBtn.innerText = 'Stok Habis';
            if (waitlistBox) waitlistBox.classList.remove('hidden');
        } else {
            stockFeedback.innerHTML = `<span class="text-emerald-700 font-bold">Tersedia ${stock} unit</span>`;
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            submitBtn.innerHTML = `
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span>Masukkan Keranjang</span>
            `;
            if (waitlistBox) waitlistBox.classList.add('hidden');
        }
    }

    const garmentLength = {{ $product->length_cm ?? 110 }};

    function calculateFit(btn, userHeight) {
        document.querySelectorAll('.fit-btn').forEach(b => {
            b.classList.remove('bg-neutral-950', 'text-white', 'border-neutral-950');
            b.classList.add('bg-white', 'text-neutral-800', 'border-neutral-300');
        });
        if (btn) {
            btn.classList.remove('bg-white', 'text-neutral-800', 'border-neutral-300');
            btn.classList.add('bg-neutral-950', 'text-white', 'border-neutral-950');
        }

        const descElem = document.getElementById('fit-description');

        let resultText = "";
        if (garmentLength >= 120) {
            if (userHeight <= 155) {
                resultText = `Untuk tinggi ${userHeight} cm, gaun sepanjang ${garmentLength} cm akan jatuh pas di mata kaki (maxi drape anggun tanpa menyentuh lantai). Rekomendasi sepatu: flat shoes atau heels 3 cm.`;
            } else if (userHeight <= 163) {
                resultText = `Untuk tinggi ${userHeight} cm, gaun sepanjang ${garmentLength} cm akan jatuh sedikit di atas mata kaki (panjang semata kaki ideal untuk bergerak leluasa).`;
            } else {
                resultText = `Untuk tinggi ${userHeight} cm, gaun sepanjang ${garmentLength} cm akan jatuh di pertengahan betis bawah (midi-maxi silhouette).`;
            }
        } else {
            if (userHeight <= 155) {
                resultText = `Untuk tinggi ${userHeight} cm, outer sepanjang ${garmentLength} cm akan jatuh di sekitar betis tengah (tampilan layering elegan yang memberi kesan lebih jenjang).`;
            } else if (userHeight <= 163) {
                resultText = `Untuk tinggi ${userHeight} cm, outer sepanjang ${garmentLength} cm akan jatuh tepat di bawah lutut (siluet effortless dan pas untuk mobilitas harian).`;
            } else {
                resultText = `Untuk tinggi ${userHeight} cm, outer sepanjang ${garmentLength} cm akan jatuh pas di sekeliling lutut (panjang proporsional dan clean look).`;
            }
        }

        descElem.innerHTML = resultText;
    }

    function recommendSizeByChest(val) {
        const chest = parseInt(val);
        const rows = document.querySelectorAll('.size-chart-row');
        const info = document.getElementById('chest-rec-text');
        rows.forEach(r => r.classList.remove('bg-[#FAF8F5]', 'ring-1', 'ring-[#BA805E]'));
        if (!chest || chest < 70 || !rows.length) {
            if (info) info.classList.add('hidden');
            return;
        }
        // Pilih ukuran terkecil yang lingkar dadanya >= lingkar dada + 6 cm kelonggaran
        let match = null;
        rows.forEach(r => {
            const c = parseInt(r.dataset.chest || 0);
            if (!match && c >= chest + 6) match = r;
        });
        if (!match) match = rows[rows.length - 1];
        match.classList.add('bg-[#FAF8F5]', 'ring-1', 'ring-[#BA805E]');
        if (info) {
            info.textContent = `Rekomendasi ukuran untuk LD ${chest} cm: ${match.dataset.size} (nyaman dengan kelonggaran ±6 cm).`;
            info.classList.remove('hidden');
        }
    }

    // Auto-trigger on page load for the first checked SKU
    document.addEventListener('DOMContentLoaded', () => {
        const checked = document.querySelector('input[name="sku_id"]:checked');
        if (checked) onSelectSku(checked);
        const defaultFit = document.querySelectorAll('.fit-btn')[1];
        if (defaultFit) calculateFit(defaultFit, 158);
    });
</script>
@endsection
