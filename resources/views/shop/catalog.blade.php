@extends('layouts.shop')

@php
    $activeSeries = $allSeries->firstWhere('code', request('series'));
    $seriesName = $activeSeries?->name;
    $categoryNames = $categories->mapWithKeys(fn ($category) => [$category => match ($category) {
        'outerwear' => 'Modest Outerwear',
        'scarf' => 'Voal Scarves',
        default => \Illuminate\Support\Str::headline($category),
    }]);
    $categoryName = $categoryNames->get(request('category'));
    $catalogName = implode(' · ', array_filter([$seriesName, $categoryName])) ?: 'All Collections';
    $catalogDesc = $activeSeries?->description
        ?: 'Koleksi modest outerwear, kimono, dan heritage trench MOZÉRA. Dirancang dengan potongan santun wudhu-friendly dan material ringan untuk iklim tropis.';
    $bannerImg = $activeSeries?->banner_image ?: '/images/try-the-look/look1-puspa-kimono.webp';
@endphp

@section('title', $catalogName . ' — MOZÉRA')
@section('meta_description', Str::limit(strip_tags($catalogDesc), 155))
@section('og_image', url($bannerImg))

@push('head')
@php
    $collectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $catalogName . ' — MOZÉRA',
        'description' => strip_tags($catalogDesc),
        'url' => url()->current(),
        'mainEntity' => [
            '@type' => 'ItemList',
            'numberOfItems' => $products->count(),
            'itemListElement' => $products->values()->map(fn ($p, $idx) => [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'url' => route('shop.product', $p->slug),
                'name' => $p->name,
                'image' => url($p->primary_image),
            ])->all(),
        ],
    ];
    $bcItems = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('shop.home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Koleksi', 'item' => route('shop.catalog')],
    ];
    if ($seriesName) {
        $bcItems[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $seriesName, 'item' => route('shop.catalog', ['series' => $activeSeries->code])];
    }
    $bcSchema = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $bcItems];
@endphp
<script type="application/ld+json">{!! json_encode($collectionSchema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
<script type="application/ld+json">{!! json_encode($bcSchema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
@php
    $colorMap = [
        'Terracotta' => '#BA805E',
        'Sage Green' => '#8C9A86',
        'Indigo Navy' => '#2D3A4B',
        'Heritage Parang' => '#6A4A33',
        'Dusty Pink' => '#D8A49B',
        'Olive Ash' => '#878C74',
        'Ivory Sand' => '#DCD3C5',
        'Burgundy Wine' => '#691F2B',
        'Midnight Indigo' => '#1F2430',
    ];
@endphp

<div class="bg-[#FAF9F6]">
    <!-- 1. EDITORIAL COLLECTION HEADER BANNER -->
    <section class="w-full border-b border-[#E6DDD0] bg-[#EFE8DD]">
        <div class="mx-auto max-w-[1320px] grid grid-cols-1 lg:grid-cols-12 items-stretch">
            <div class="lg:col-span-7 px-4 sm:px-8 lg:px-12 py-10 sm:py-14 flex flex-col justify-between gap-6">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[11px] uppercase tracking-[0.18em] text-neutral-500">
                    <a href="{{ route('shop.home') }}" class="hover:text-neutral-950 transition-colors">Beranda</a>
                    <span>/</span>
                    <a href="{{ route('shop.catalog') }}" class="{{ !$seriesName && !$categoryName ? 'text-neutral-950 font-semibold' : 'hover:text-neutral-950' }}">Koleksi</a>
                    @if($seriesName)
                        <span>/</span>
                        <span class="text-[#8A4F35] font-semibold">{{ $seriesName }}</span>
                    @elseif($categoryName)
                        <span>/</span>
                        <span class="text-[#8A4F35] font-semibold">{{ $categoryName }}</span>
                    @endif
                </nav>

                <div class="space-y-3">
                    <span class="text-[10px] uppercase tracking-[0.28em] font-semibold text-[#8A4F35] block">
                        {{ $seriesName ? 'Curated Series' : 'MOZÉRA Atelier' }}
                    </span>
                    <h1 class="font-serif text-[clamp(2.2rem,4.6vw,3.6rem)] font-medium text-neutral-950 leading-[1.05] tracking-tight">
                        {{ $catalogName }}
                    </h1>
                    <p class="text-xs sm:text-sm text-neutral-700 font-light max-w-xl leading-relaxed">
                        {{ $catalogDesc }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-6 pt-2 text-[11px] uppercase tracking-[0.16em] text-neutral-600">
                    <span><strong class="text-neutral-950 font-semibold">{{ $products->total() }}</strong> Produk Tersedia</span>
                    <span>&bull;</span>
                    <a href="{{ route('shop.home') }}#fit-helper" class="underline underline-offset-4 hover:text-[#8A4F35]">Panduan Panjang Outer</a>
                </div>
            </div>

            <div class="lg:col-span-5 bg-[#E6DDD0] min-h-[240px] sm:min-h-[320px] flex items-end justify-center overflow-hidden">
                <img
                    src="{{ $bannerImg }}"
                    alt="{{ $catalogName }} — MOZÉRA"
                    class="{{ $activeSeries ? 'h-[260px] sm:h-[320px] w-auto object-contain object-bottom pt-6' : 'h-full w-full max-h-[340px] object-cover object-[50%_20%]' }}"
                >
            </div>
        </div>
    </section>

    <!-- 2. HAIRLINE SERIES TABS & MINIMAL FILTER BAR -->
    <div class="mx-auto max-w-[1320px] px-4 sm:px-8 pt-8 pb-16 space-y-8">
        <div class="border-b border-[#E6DDD0] pb-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <!-- Series Editorial Tabs (No Pills!) -->
            <nav aria-label="Filter koleksi" class="flex items-center gap-6 overflow-x-auto text-xs uppercase tracking-[0.16em] pb-1">
                <a href="{{ route('shop.catalog', array_filter(['category' => request('category')])) }}"
                    class="whitespace-nowrap pb-1.5 border-b-2 transition-colors {{ !request('series') ? 'border-neutral-950 text-neutral-950 font-semibold' : 'border-transparent text-neutral-500 hover:text-neutral-900' }}">
                    Semua
                </a>
                @foreach($allSeries as $s)
                    <a href="{{ route('shop.catalog', array_filter(['series' => $s->code, 'category' => request('category')])) }}"
                        class="whitespace-nowrap pb-1.5 border-b-2 transition-colors {{ request('series') === $s->code ? 'border-neutral-950 text-neutral-950 font-semibold' : 'border-transparent text-neutral-500 hover:text-neutral-900' }}">
                        {{ $s->name }}
                    </a>
                @endforeach
            </nav>

            <!-- Compact Search & Sort Form -->
            <details id="cari-produk" class="scroll-mt-20" open>
                <summary class="cursor-pointer py-2 text-xs font-semibold uppercase tracking-wider text-neutral-700 lg:hidden">Cari &amp; Filter</summary>
                <form role="search" method="GET" action="{{ route('shop.catalog') }}" class="flex flex-wrap items-center gap-2.5 text-xs pt-2 lg:pt-0">
                    @if(request('series'))
                        <input type="hidden" name="series" value="{{ request('series') }}">
                    @endif
                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama, warna, bahan..."
                        aria-label="Cari produk"
                        class="w-full sm:w-52 px-3 py-2 bg-white border border-[#D8CEBF] text-neutral-900 focus:border-neutral-950 focus:outline-none"
                    >
                    @if($categories->count() > 1)
                        <select name="category" aria-label="Kategori" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-[#D8CEBF] text-neutral-800 focus:border-neutral-950 focus:outline-none">
                            <option value="">Semua kategori</option>
                            @foreach($categoryNames as $value => $name)
                                <option value="{{ $value }}" @selected(request('category') === $value)>{{ $name }}</option>
                            @endforeach
                        </select>
                    @endif
                    <select name="sort" aria-label="Urutkan" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-[#D8CEBF] text-neutral-800 focus:border-neutral-950 focus:outline-none">
                        <option value="latest">Terbaru</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga terendah</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga tertinggi</option>
                    </select>
                    <button type="submit" class="px-5 py-2 bg-neutral-950 hover:bg-[#BA805E] text-white text-[11px] font-semibold uppercase tracking-[0.16em] transition-colors cursor-pointer">
                        Terapkan
                    </button>
                    @if(request()->anyFilled(['category', 'series', 'search']) || in_array(request('sort'), ['price_asc', 'price_desc']))
                        <a href="{{ route('shop.catalog') }}" class="px-2 py-2 text-[11px] text-neutral-500 hover:text-neutral-950 underline underline-offset-4">Reset</a>
                    @endif
                </form>
            </details>
        </div>

        <!-- 3. EDITORIAL LOOKBOOK PRODUCT GRID -->
        @if($products->isEmpty())
            <div class="text-center py-20 border-y border-[#E6DDD0]">
                <h2 class="font-serif text-2xl font-medium text-neutral-950">Tidak Ada Produk yang Sesuai</h2>
                <p class="text-xs text-neutral-500 mt-2 max-w-sm mx-auto">Coba sesuaikan kata kunci pencarian atau tampilkan semua koleksi.</p>
                <a href="{{ route('shop.catalog') }}" class="mt-6 inline-block px-7 py-3 bg-neutral-950 text-white text-[11px] font-semibold uppercase tracking-[0.18em] hover:bg-[#BA805E] transition-colors">
                    Tampilkan Semua Koleksi
                </a>
            </div>
        @elseif($products->total() === 1)
            @php $product = $products->first(); @endphp
            <article class="grid overflow-hidden border-y border-[#E6DDD0] sm:grid-cols-12">
                <a href="{{ route('shop.product', $product->slug) }}" class="sm:col-span-5 block overflow-hidden bg-[#EFE7DB] flex items-end justify-center pt-8 px-6 min-h-[360px]" aria-label="{{ $product->name }}">
                    <img src="{{ $product->primary_image }}" alt="{{ $product->name }}" class="h-[340px] sm:h-[420px] w-auto object-contain object-bottom hover:scale-[1.03] transition-transform duration-500">
                </a>
                <div class="sm:col-span-7 flex flex-col items-start justify-center px-4 py-8 sm:px-12 lg:px-16 space-y-4">
                    <p class="text-[10px] uppercase tracking-[0.26em] font-semibold text-[#8A4F35]">{{ $product->series?->name ?? ucfirst($product->category) }}</p>
                    <h2 class="font-serif text-3xl sm:text-4xl font-medium leading-tight text-neutral-950">
                        <a href="{{ route('shop.product', $product->slug) }}" class="hover:text-[#BA805E] transition-colors">{{ $product->name }}</a>
                    </h2>
                    <p class="text-base font-semibold tabular-nums text-neutral-900">
                        {{ \App\Modules\Shared\Money\Money::format($product->min_price) }}
                        @if($product->is_preorder) <span class="text-xs font-normal text-[#8A4F35] ml-2">· Pre-Order</span> @endif
                    </p>
                    @if($product->material)
                        <p class="text-xs sm:text-sm text-neutral-600 font-light">{{ $product->material }}</p>
                    @endif
                    <p class="text-xs text-neutral-500">{{ $product->skus->pluck('color')->filter()->unique()->implode(' · ') }}</p>
                    <a href="{{ route('shop.product', $product->slug) }}" class="mt-2 inline-flex min-h-11 items-center bg-neutral-950 hover:bg-[#BA805E] px-7 text-[11px] font-semibold uppercase tracking-[0.18em] text-white transition-colors">
                        Lihat produk &rarr;
                    </a>
                </div>
            </article>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">
                @foreach($products as $product)
                    @php
                        $uniqueColors = $product->skus->pluck('color')->filter()->unique()->values();
                        $uniqueSizes = $product->skus->pluck('size')->filter()->unique()->values();
                        $galleryList = collect($product->all_images ?? [$product->primary_image])->filter()->values();
                    @endphp
                    <article class="group relative flex flex-col" data-product-card>
                        <div class="relative aspect-[3/4] bg-gradient-to-b from-[#EFE7DB] to-[#F7F3EC] overflow-hidden">
                            <a href="{{ route('shop.product', $product->slug) }}" class="block w-full h-full relative" aria-label="{{ $product->name }}">
                                @if($product->is_preorder)
                                    <span class="absolute top-4 left-4 text-[9px] uppercase tracking-[0.2em] font-semibold text-[#8A4F35] bg-[#FAF9F6]/95 border border-[#E6DDD0] px-2.5 py-1 z-20">
                                        Pre-Order
                                    </span>
                                @endif

                                <!-- Primary Studio Layer (Stable on Hover — Swaps Only When Clicking Color Swatch) -->
                                <div class="absolute inset-0 flex items-end justify-center pt-8 px-4">
                                    <div class="w-28 h-2.5 bg-neutral-950/10 rounded-full blur-[3px] absolute bottom-3 pointer-events-none"></div>
                                    <img
                                        data-card-primary
                                        src="{{ $product->primary_image }}"
                                        alt="{{ $product->name }} — {{ $product->series?->name ?? 'MOZÉRA' }}"
                                        loading="lazy"
                                        class="relative z-10 h-[92%] w-auto max-w-full object-contain object-bottom transition-transform duration-500 ease-out group-hover:scale-[1.03]"
                                    >
                                </div>

                                <!-- Subtle Editorial Quick-Info Bar on Hover -->
                                <div class="absolute inset-x-0 bottom-0 z-20 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out bg-[#FAF9F6]/95 backdrop-blur-xs border-t border-[#E6DDD0] px-4 py-2.5 flex items-center justify-between gap-2 text-[10px] uppercase tracking-[0.16em]">
                                    <span class="text-neutral-500 truncate">
                                        {{ $uniqueSizes->isNotEmpty() ? $uniqueSizes->take(4)->implode(' · ') : 'All Size' }}
                                    </span>
                                    <span class="font-semibold text-neutral-950 shrink-0">Lihat Detail &rarr;</span>
                                </div>
                            </a>

                            <!-- Integrated Minimal Wishlist Button -->
                            <button
                                type="button"
                                data-wishlist-slug="{{ $product->slug }}"
                                onclick="toggleWishlistItem({ slug: '{{ $product->slug }}', name: @js($product->name), price: '{{ \App\Modules\Shared\Money\Money::format($product->min_price) }}', image: '{{ $product->primary_image }}', url: '{{ route('shop.product', $product->slug) }}' })"
                                aria-label="Simpan {{ $product->name }} ke Wishlist"
                                class="absolute top-3.5 right-3.5 z-30 grid size-9 place-items-center bg-transparent hover:bg-[#FAF9F6]/85 text-neutral-700 hover:text-[#BA805E] transition-colors cursor-pointer"
                            >
                                <svg class="size-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                            </button>
                        </div>

                        <div class="pt-4 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] uppercase tracking-[0.2em] text-neutral-500">
                                    {{ $product->series?->name ?? ucfirst($product->category) }}
                                </span>
                                @if($uniqueColors->count() > 0)
                                    <div class="flex items-center gap-1.5" role="group" aria-label="Pilihan warna {{ $product->name }}">
                                        @foreach($uniqueColors->take(4) as $cIdx => $col)
                                            @php
                                                $swatchImg = $galleryList->get($cIdx) ?? $product->primary_image;
                                            @endphp
                                            <button
                                                type="button"
                                                onclick="selectCardSwatch(this, '{{ $swatchImg }}')"
                                                title="{{ $col }}"
                                                aria-label="Warna {{ $col }}"
                                                class="card-swatch w-3 h-3 rounded-full border transition-all cursor-pointer {{ $cIdx === 0 ? 'ring-1 ring-offset-2 ring-neutral-950 border-neutral-400' : 'border-neutral-300 hover:scale-110' }}"
                                                style="background-color: {{ $colorMap[$col] ?? '#BA805E' }};"
                                            ></button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <h2 class="font-serif text-lg sm:text-xl font-medium text-neutral-950 group-hover:text-[#BA805E] transition-colors leading-snug">
                                <a href="{{ route('shop.product', $product->slug) }}">{{ $product->name }}</a>
                            </h2>

                            <div class="flex items-center justify-between gap-2 pt-0.5">
                                <p class="text-xs sm:text-sm font-medium tabular-nums text-neutral-800">
                                    {{ \App\Modules\Shared\Money\Money::format($product->min_price) }}
                                </p>
                                @if(($product->reviews_count ?? 0) > 0)
                                    <span class="text-[11px] text-[#8A4F35] font-medium">
                                        ★ {{ number_format((float) $product->reviews_avg_rating, 1) }} ({{ $product->reviews_count }})
                                    </span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pt-6">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>

<script>
    function selectCardSwatch(btn, imgSrc) {
        const card = btn.closest('[data-product-card]');
        if (!card) return;
        const primaryImg = card.querySelector('[data-card-primary]');
        const hoverLayer = card.querySelector('[data-card-hover-layer]');
        if (primaryImg && imgSrc) {
            primaryImg.src = imgSrc;
        }
        if (hoverLayer) {
            hoverLayer.classList.add('hidden');
        }
        card.querySelectorAll('.card-swatch').forEach(s => {
            s.classList.remove('ring-1', 'ring-offset-2', 'ring-neutral-950', 'border-neutral-400');
            s.classList.add('border-neutral-300');
        });
        btn.classList.remove('border-neutral-300');
        btn.classList.add('ring-1', 'ring-offset-2', 'ring-neutral-950', 'border-neutral-400');
    }
</script>
@endsection
