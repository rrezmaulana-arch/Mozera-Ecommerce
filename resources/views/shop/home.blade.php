@extends('layouts.shop')

@section('title', 'MOZÉRA — Timeless Modest Wear & Premium Outerwear')
@section('meta_description', 'Explore MOZÉRA modest wear from Indonesia. Discover printed kimono outerwear and heritage trench coats in the new campaign.')

@push('head')
@php
    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'MOZÉRA',
        'url' => url('/'),
        'description' => 'Modest wear dan outerwear premium Indonesia: kimono outer dan trench linen.',
    ];
    $websiteSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'MOZÉRA',
        'url' => url('/'),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => url('/collections') . '?search={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($orgSchema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
<script type="application/ld+json">{!! json_encode($websiteSchema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
<div class="bg-[#FAF9F6] text-neutral-900">

    <!-- 1. FULL-BLEED CINEMA HERO (Video / Campaign Ad Carousel) -->
    @php
        $slides = isset($heroSlides) && $heroSlides->isNotEmpty()
            ? $heroSlides
            : collect([(object) [
                'eyebrow' => 'Heritage Campaign 2026',
                'title' => 'Modest Silhouettes, Crafted for Movement.',
                'subtitle' => 'Outerwear linen dan kimono bermotif edisi terbatas dari Indonesia.',
                'cta_label' => 'Belanja Koleksi',
                'cta_url' => route('shop.catalog'),
                'secondary_label' => 'Try The Look',
                'secondary_url' => '#try-the-look',
                'media_path' => '/images/try-the-look/look2-sept-trench.webp',
                'media_type' => 'image',
                'display_mode' => 'cover',
            ]]);
    @endphp
    <section
        id="campaign-hero"
        aria-roledescription="carousel"
        aria-label="Video Kampanye dan Iklan MOZÉRA"
        class="relative w-full h-[78vh] sm:h-[86vh] min-h-[520px] max-h-[860px] bg-[#14110F] text-white overflow-hidden select-none"
    >
        @foreach($slides as $sIdx => $slide)
            <div
                data-hero-slide="{{ $sIdx }}"
                aria-hidden="{{ $loop->first ? 'false' : 'true' }}"
                class="hero-slide {{ $loop->first ? 'is-active opacity-100 z-10 pointer-events-auto' : 'opacity-0 z-0 pointer-events-none' }} absolute inset-0 transition-opacity duration-700 ease-out flex items-end"
            >
                @if($slide->media_type === 'video')
                    <video
                        autoplay
                        muted
                        loop
                        playsinline
                        class="hero-video absolute inset-0 h-full w-full object-cover"
                    >
                        <source src="{{ $slide->media_path }}" type="video/mp4">
                    </video>
                @else
                    <img
                        src="{{ $slide->media_path }}"
                        alt="{{ $slide->title }}"
                        @if($loop->first) fetchpriority="high" @else loading="lazy" @endif
                        class="hero-ken-burns absolute inset-0 h-full w-full object-cover object-[50%_20%]"
                    >
                @endif

                <div class="absolute inset-0 bg-gradient-to-t from-[#120F0D]/85 via-[#120F0D]/25 to-[#120F0D]/10 pointer-events-none"></div>

                <div class="relative z-10 mx-auto w-full max-w-[1320px] px-12 sm:px-16 lg:px-20 pb-20 sm:pb-24">
                    <div class="max-w-xl space-y-3.5">
                        @if(!empty($slide->eyebrow))
                            <p class="text-[10px] sm:text-[11px] uppercase tracking-[0.32em] font-medium text-[#E8CCB3]">
                                {{ $slide->eyebrow }}
                            </p>
                        @endif
                        <h1 class="font-serif text-[clamp(2.2rem,5vw,4.1rem)] font-normal leading-[1.03] tracking-tight text-white">
                            {{ $slide->title }}
                        </h1>
                        @if(!empty($slide->subtitle))
                            <p class="text-xs sm:text-sm text-stone-200/85 font-light max-w-md leading-relaxed">
                                {{ $slide->subtitle }}
                            </p>
                        @endif
                        <div class="pt-3 flex flex-wrap items-center gap-3.5">
                            <a href="{{ $slide->cta_url }}" class="inline-flex items-center gap-2.5 bg-white text-neutral-950 hover:bg-[#BA805E] hover:text-white px-7 py-3.5 text-[11px] font-semibold uppercase tracking-[0.2em] transition-all duration-300">
                                <span>{{ $slide->cta_label }}</span>
                                <span>&rarr;</span>
                            </a>
                            @if(!empty($slide->secondary_label) && !empty($slide->secondary_url))
                                <a href="{{ $slide->secondary_url }}" class="inline-flex items-center gap-2 border border-white/50 bg-black/20 backdrop-blur-xs hover:bg-white hover:text-neutral-950 px-6 py-3.5 text-[11px] font-semibold uppercase tracking-[0.2em] text-white transition-all duration-300">
                                    <span>{{ $slide->secondary_label }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        @if($slides->count() > 1)
            <button
                type="button"
                onclick="stepHeroSlide(-1)"
                aria-label="Slide Sebelumnya"
                class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-30 w-10 h-10 sm:w-11 sm:h-11 rounded-full border border-white/25 bg-black/25 hover:bg-white hover:text-neutral-950 text-white backdrop-blur-md flex items-center justify-center transition-all duration-300 cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button
                type="button"
                onclick="stepHeroSlide(1)"
                aria-label="Slide Berikutnya"
                class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-30 w-10 h-10 sm:w-11 sm:h-11 rounded-full border border-white/25 bg-black/25 hover:bg-white hover:text-neutral-950 text-white backdrop-blur-md flex items-center justify-center transition-all duration-300 cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 5l7 7-7 7"/></svg>
            </button>
        @endif

        <!-- Bottom Bar: Slide Progress + Scroll Cue -->
        <div class="absolute bottom-6 inset-x-0 z-30 mx-auto max-w-[1320px] px-12 sm:px-16 lg:px-20 flex items-center justify-between gap-4">
            @if($slides->count() > 1)
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide kampanye">
                        @foreach($slides as $sIdx => $slide)
                            <button
                                type="button"
                                onclick="goToHeroSlide({{ $sIdx }})"
                                data-hero-dot="{{ $sIdx }}"
                                aria-label="Slide {{ $sIdx + 1 }}"
                                class="hero-dot h-[2px] transition-all duration-300 cursor-pointer {{ $loop->first ? 'w-10 bg-white' : 'w-5 bg-white/35 hover:bg-white/70' }}"
                            ></button>
                        @endforeach
                    </div>
                    <span class="font-mono text-[10px] tracking-[0.2em] text-white/75 tabular-nums">
                        <span id="hero-current-num">01</span>/{{ str_pad((string) $slides->count(), 2, '0', STR_PAD_LEFT) }}
                    </span>
                </div>
            @else
                <span></span>
            @endif

            <a href="#koleksi-terbaru" class="hidden sm:inline-flex items-center gap-2 text-[10px] uppercase tracking-[0.26em] text-white/70 hover:text-white transition-colors">
                <span>Scroll</span>
                <span aria-hidden="true">&darr;</span>
            </a>
        </div>
    </section>

    <!-- 2. WHISPER-QUIET ATELIER RIBBON -->
    <div class="border-b border-[#EAE1D5]/80 bg-[#FAF9F6]">
        <div class="mx-auto max-w-[1320px] px-4 sm:px-8 py-4 flex flex-wrap items-center justify-center sm:justify-between gap-x-8 gap-y-2 text-[10px] sm:text-[11px] uppercase tracking-[0.22em] text-neutral-500">
            <span>Small-Batch Modest Outerwear</span>
            <span class="hidden sm:inline text-[#D5C3AE]">&bull;</span>
            <span>Wudhu-Friendly Cut</span>
            <span class="hidden sm:inline text-[#D5C3AE]">&bull;</span>
            <span>Crafted in Indonesia</span>
            <span class="hidden sm:inline text-[#D5C3AE]">&bull;</span>
            <span>Tukar Ukuran Mudah</span>
        </div>
    </div>

    <!-- 3. NEW ARRIVALS: OPEN ASYMMETRIC EDITORIAL SPREAD (Zero Boxy Cards) -->
    @if($featuredProducts->isNotEmpty())
    <section id="koleksi-terbaru" class="mx-auto max-w-[1320px] px-4 sm:px-8 py-16 sm:py-24 scroll-mt-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
            <!-- Left: Editorial Index & Fluid List -->
            <div class="lg:col-span-6 space-y-8 order-2 lg:order-1">
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-4">
                        <span class="text-[10px] uppercase tracking-[0.28em] font-semibold text-[#BA805E]">New Arrivals</span>
                        <a href="{{ route('shop.catalog') }}" class="text-[11px] uppercase tracking-[0.16em] text-neutral-600 hover:text-[#BA805E] underline underline-offset-4 transition-colors">
                            Semua Katalog
                        </a>
                    </div>
                    <h2 id="na-title" class="font-serif text-[clamp(2.1rem,3.8vw,3.3rem)] font-medium text-neutral-950 leading-[1.06]">
                        {{ $featuredProducts[0]->name }}
                    </h2>
                    <p id="na-desc" class="text-xs sm:text-sm text-neutral-600 font-light leading-relaxed max-w-md pt-1">
                        {{ $featuredProducts[0]->description ?: 'Potongan santun dengan material ringan pilihan yang nyaman dipakai dari pagi hingga malam.' }}
                    </p>
                </div>

                <!-- Price + Material Readout -->
                <div class="flex flex-wrap items-baseline gap-x-5 gap-y-1">
                    <span id="na-price" class="font-sans tabular-nums text-xl sm:text-2xl font-semibold text-neutral-950">
                        {{ \App\Modules\Shared\Money\Money::format($featuredProducts[0]->min_price) }}
                    </span>
                    <span id="na-meta" class="text-xs text-[#8A4F35]">
                        {{ collect([$featuredProducts[0]->series?->name, $featuredProducts[0]->material])->filter()->implode(' · ') }}
                    </span>
                </div>

                <!-- Hairline Interactive Product List (No Boxes!) -->
                <div class="divide-y divide-[#E6DDD0] border-y border-[#E6DDD0]" role="tablist" aria-label="Pilih produk terbaru">
                    @foreach($featuredProducts->take(3) as $nIdx => $fp)
                        <button
                            type="button"
                            onclick="selectNewArrival({{ $nIdx }})"
                            onmouseenter="selectNewArrival({{ $nIdx }})"
                            data-na-tab="{{ $nIdx }}"
                            data-name="{{ $fp->name }}"
                            data-desc="{{ $fp->description ?: 'Potongan santun dengan material ringan pilihan.' }}"
                            data-price="{{ \App\Modules\Shared\Money\Money::format($fp->min_price) }}"
                            data-meta="{{ collect([$fp->series?->name, $fp->material])->filter()->implode(' · ') }}"
                            data-img="{{ $fp->primary_image }}"
                            data-url="{{ route('shop.product', $fp->slug) }}"
                            data-po="{{ $fp->is_preorder ? '1' : '0' }}"
                            class="na-tab w-full py-4 flex items-center justify-between gap-4 text-left transition-all cursor-pointer group {{ $loop->first ? 'text-neutral-950' : 'text-neutral-400 hover:text-neutral-800' }}"
                        >
                            <div class="flex items-baseline gap-4 min-w-0">
                                <span class="font-mono text-[11px] {{ $loop->first ? 'text-[#BA805E]' : 'text-neutral-400' }}">0{{ $nIdx + 1 }}</span>
                                <span class="font-serif text-lg sm:text-xl font-medium truncate">{{ $fp->name }}</span>
                            </div>
                            <span class="shrink-0 text-xs font-sans tabular-nums">{{ \App\Modules\Shared\Money\Money::format($fp->min_price) }}</span>
                        </button>
                    @endforeach
                </div>

                <div>
                    <a id="na-cta" href="{{ route('shop.product', $featuredProducts[0]->slug) }}" class="inline-flex items-center gap-3 bg-neutral-950 hover:bg-[#BA805E] text-white px-8 py-3.5 text-[11px] font-semibold uppercase tracking-[0.2em] transition-colors">
                        <span>Lihat Detail Produk</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Right: Clean Studio Stage (No Arch / No Pill) -->
            <a id="na-img-link" href="{{ route('shop.product', $featuredProducts[0]->slug) }}" class="lg:col-span-6 order-1 lg:order-2 group relative flex items-end justify-center min-h-[380px] sm:min-h-[490px] pt-10 bg-gradient-to-b from-[#EFE7DB] to-[#F7F3EC] overflow-hidden">
                <span id="na-po-badge" class="{{ $featuredProducts[0]->is_preorder ? '' : 'hidden' }} absolute top-5 left-5 bg-white/95 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#8A4F35] z-10">
                    Pre-Order
                </span>
                <img
                    id="na-img"
                    src="{{ $featuredProducts[0]->primary_image }}"
                    alt="{{ $featuredProducts[0]->name }}"
                    loading="lazy"
                    class="relative z-10 h-[350px] sm:h-[460px] w-auto object-contain object-bottom group-hover:scale-[1.03] transition-transform duration-700 ease-out"
                >
            </a>
        </div>
    </section>
    @endif

    <!-- 4. TRY THE LOOK (Interactive 3-Angle Runway) -->
    @if($curatedLooks->isNotEmpty())
    <section id="try-the-look" class="w-full relative py-16 lg:py-22 bg-gradient-to-b from-[#F4EDE3] via-[#FAF6F0] to-[#FAF9F6] select-none scroll-mt-16 overflow-hidden">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 text-center shrink-0 mb-4">
            <span class="text-[10px] sm:text-[11px] uppercase tracking-[0.3em] font-semibold text-[#BA805E] block">
                Modest Outerwear
            </span>
            <h2 class="font-serif text-[clamp(2.1rem,4.6vw,3.3rem)] font-medium text-neutral-950 mt-1.5 tracking-tight leading-tight">
                Try The <span class="italic font-normal text-[#BA805E]">Look.</span>
            </h2>
            <p class="text-xs sm:text-sm text-neutral-500 font-light mt-1.5 max-w-md mx-auto">
                Geser model di runway. Ketuk model tengah untuk melihat detail depan, samping, dan belakang.
            </p>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex flex-col items-center justify-center my-auto">
            <div class="relative w-full h-[330px] sm:h-[420px] md:h-[480px] lg:h-[530px] flex items-center justify-center pb-4 sm:pb-5 overflow-hidden" id="open-runway-stage">
                <div class="absolute inset-x-3 sm:inset-x-10 lg:inset-x-20 top-2 bottom-4 rounded-t-[150px] sm:rounded-t-[220px] lg:rounded-t-[280px] bg-gradient-to-b from-white/75 via-white/30 to-transparent pointer-events-none -z-0"></div>

                @foreach($curatedLooks as $idx => $look)
                    <div
                        id="runway-model-{{ $idx }}"
                        role="button" tabindex="{{ $loop->first ? 0 : -1 }}" aria-label="{{ $look['title'] }}, tampilkan atau tutup tiga sudut" aria-expanded="false"
                        data-type="{{ $look['type_label'] }}" data-title="{{ $look['title'] }}" data-detail="{{ $look['vibe'] }}" data-url="{{ $look['product_url'] }}"
                        class="runway-model-item {{ $loop->first ? 'is-current' : '' }} absolute bottom-2 sm:bottom-3 flex flex-col items-center justify-end cursor-pointer z-10 group"
                    >
                        <div class="relative h-[255px] sm:h-[340px] md:h-[400px] lg:h-[465px] flex items-end justify-center">
                            <div id="angle-side-wrap-{{ $idx }}" class="runway-angle-wrap absolute bottom-0 -left-16 sm:-left-28 md:-left-36 lg:-left-48 opacity-0 scale-90 -translate-x-6 z-0 flex flex-col items-center pointer-events-none">
                                <span class="text-[9px] uppercase tracking-[0.18em] font-semibold text-neutral-700 bg-[#FAF9F6]/95 border border-[#E6DDD0] px-2.5 py-0.5 mb-1">
                                    Tampak Samping
                                </span>
                                <img
                                    id="angle-side-{{ $idx }}"
                                    src="{{ $look['side_image'] }}"
                                    loading="lazy" alt="{{ $look['title'] }} — tampak samping"
                                    class="h-[235px] sm:h-[315px] md:h-[370px] lg:h-[430px] w-auto max-w-none object-contain select-none"
                                >
                            </div>

                            <div class="flex flex-col items-center z-10">
                                <span id="angle-front-tag-{{ $idx }}" class="opacity-0 transition-opacity duration-300 text-[9px] uppercase tracking-[0.18em] font-semibold text-[#8A4F35] bg-[#FAF9F6]/95 border border-[#DFD2C0] px-2.5 py-0.5 mb-1">
                                    Tampak Depan
                                </span>
                                <img
                                    id="angle-front-{{ $idx }}"
                                    src="{{ $look['model_image'] }}"
                                    alt="{{ $look['title'] }} — Model Modest MOZÉRA"
                                    class="h-[255px] sm:h-[340px] md:h-[400px] lg:h-[465px] w-auto max-w-none object-contain select-none pointer-events-none"
                                    loading="lazy"
                                    style="image-rendering: auto; -webkit-backface-visibility: hidden; transform: translateZ(0);"
                                >
                            </div>

                            <div id="angle-back-wrap-{{ $idx }}" class="runway-angle-wrap absolute bottom-0 -right-16 sm:-right-28 md:-right-36 lg:-right-48 opacity-0 scale-90 translate-x-6 z-0 flex flex-col items-center pointer-events-none">
                                <span class="text-[9px] uppercase tracking-[0.18em] font-semibold text-neutral-700 bg-[#FAF9F6]/95 border border-[#E6DDD0] px-2.5 py-0.5 mb-1">
                                    Tampak Belakang
                                </span>
                                <img
                                    id="angle-back-{{ $idx }}"
                                    src="{{ $look['back_image'] }}"
                                    loading="lazy" alt="{{ $look['title'] }} — tampak belakang"
                                    class="h-[235px] sm:h-[315px] md:h-[370px] lg:h-[430px] w-auto max-w-none object-contain select-none"
                                >
                            </div>
                        </div>
                    </div>
                @endforeach

                <button
                    type="button"
                    data-look-step="-1"
                    aria-label="Look Sebelumnya"
                    class="flex absolute left-2 sm:left-4 xl:left-6 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/90 hover:bg-neutral-950 hover:text-white text-neutral-800 shadow-sm backdrop-blur-md items-center justify-center transition-all duration-300 cursor-pointer z-30"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button
                    type="button"
                    data-look-step="1"
                    aria-label="Look Berikutnya"
                    class="flex absolute right-2 sm:right-4 xl:right-6 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/90 hover:bg-neutral-950 hover:text-white text-neutral-800 shadow-sm backdrop-blur-md items-center justify-center transition-all duration-300 cursor-pointer z-30"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>

        <div class="max-w-xl mx-auto px-4 mt-5 flex flex-col items-center justify-center text-center z-20">
            <span id="runway-look-type" class="text-[10px] uppercase tracking-[0.26em] font-semibold text-[#BA805E]">
                {{ $curatedLooks[0]['type_label'] }}
            </span>
            <h3 aria-live="polite" id="runway-look-title" class="font-serif text-2xl sm:text-3xl font-medium text-neutral-950 mt-1">
                {{ $curatedLooks[0]['title'] }}
            </h3>
            <p id="runway-look-vibe" class="text-xs sm:text-sm text-neutral-600 max-w-md mx-auto font-light leading-relaxed mt-1.5 mb-6">
                {{ $curatedLooks[0]['vibe'] }}
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a id="runway-look-btn" href="{{ $curatedLooks[0]['product_url'] }}" class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-white bg-neutral-950 hover:bg-[#BA805E] px-7 py-3.5 transition-colors cursor-pointer">
                    <span>Shop this look</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <a href="{{ route('shop.catalog') }}" class="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-[0.16em] text-neutral-800 hover:text-[#BA805E] px-6 py-3.5 border border-neutral-900/25 hover:border-[#BA805E] transition-colors">
                    <span>Jelajahi Katalog</span>
                </a>
            </div>
        </div>
    </section>
    @endif

    <!-- 5. STAGGERED EDITORIAL GALLERY — SHOP BY COLLECTION -->
    @if($series->isNotEmpty())
    <section class="mx-auto max-w-[1320px] px-4 sm:px-8 py-16 sm:py-24">
        <div class="mb-12 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-[10px] uppercase tracking-[0.28em] font-semibold text-[#BA805E]">The Collections</span>
                <h2 class="font-serif text-[clamp(2rem,4vw,3.1rem)] font-medium text-neutral-950 mt-1 leading-tight">
                    Shop by Collection
                </h2>
            </div>
            <a href="{{ route('shop.catalog') }}" class="text-[11px] uppercase tracking-[0.18em] text-neutral-700 hover:text-[#BA805E] underline underline-offset-4 transition-colors shrink-0">
                Lihat Semua Seri &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 lg:gap-12 items-start">
            @foreach($series as $sIdx => $collection)
                <a href="{{ route('shop.catalog', ['series' => $collection->code]) }}" class="group block {{ $sIdx === 1 ? 'sm:mt-12' : '' }}">
                    <div class="relative aspect-[4/5] overflow-hidden bg-gradient-to-b from-[#EFE7DB] to-[#F7F3EC] flex items-end justify-center pt-8 px-4">
                        @if($collection->banner_image)
                            <img
                                src="{{ $collection->banner_image }}"
                                alt="Koleksi {{ $collection->name }} MOZÉRA"
                                loading="lazy"
                                class="h-[92%] w-auto max-w-full object-contain object-bottom transition-transform duration-700 ease-out group-hover:scale-[1.04]"
                            >
                        @endif
                    </div>
                    <div class="pt-5 space-y-1.5">
                        <div class="flex items-baseline justify-between gap-3">
                            <h3 class="font-serif text-2xl sm:text-[1.7rem] font-medium text-neutral-950 group-hover:text-[#BA805E] transition-colors">
                                {{ $collection->name }}
                            </h3>
                            <span class="shrink-0 font-mono text-[10px] uppercase tracking-wider text-neutral-500">
                                {{ $collection->products_count }} pcs
                            </span>
                        </div>
                        @if($collection->description)
                            <p class="text-xs sm:text-sm leading-relaxed text-neutral-600 font-light line-clamp-2">
                                {{ $collection->description }}
                            </p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    <!-- 6. EXCLUSIVE DROP — EDITORIAL 50/50 SPLIT (Sharp Luxury, Zero Pills / Zero Small Arch) -->
    @if(!empty($spotlightDrop) && $spotlightDrop->items->isNotEmpty())
    @php
        $dropItem = $spotlightDrop->items->first();
        $dropProduct = $dropItem?->sku?->product;
        $remainingQuota = max(0, $spotlightDrop->items->sum('drop_quota') - $spotlightDrop->items->sum('sold_count'));
    @endphp
    @if($dropProduct)
    <section id="exclusive-drop" class="w-full border-y border-[#E6DDD0] bg-[#EFE8DD]">
        <div class="mx-auto max-w-[1320px] grid grid-cols-1 lg:grid-cols-12 items-stretch">
            <!-- Left: Full-Height Editorial Visual -->
            <div class="lg:col-span-6 bg-[#E5DBCD] flex items-end justify-center pt-10 px-6 min-h-[380px] sm:min-h-[480px]">
                <img
                    src="{{ $spotlightDrop->banner_url ?: $dropProduct->primary_image }}"
                    alt="{{ $spotlightDrop->title }}"
                    loading="lazy"
                    class="h-[360px] sm:h-[460px] w-auto object-contain object-bottom"
                >
            </div>

            <!-- Right: Sharp Editorial Typography & Drop Info -->
            <div class="lg:col-span-6 px-6 sm:px-12 lg:px-16 py-12 sm:py-16 flex flex-col justify-center space-y-6">
                <div class="flex flex-wrap items-center gap-3 text-[10px] uppercase tracking-[0.26em] font-semibold">
                    <span class="{{ $spotlightDrop->isLive() ? 'text-emerald-800' : 'text-[#8A4F35]' }}">
                        {{ $spotlightDrop->isLive() ? 'Live Drop' : 'Limited Release' }}
                    </span>
                    <span class="text-neutral-400">/</span>
                    <span class="text-neutral-600">{{ $spotlightDrop->drop_time->translatedFormat('d M Y · H:i') }} WIB</span>
                </div>

                <h2 class="font-serif text-[clamp(2rem,3.8vw,3.2rem)] font-medium leading-[1.06] text-neutral-950">
                    {{ $spotlightDrop->title }}
                </h2>

                <p class="text-xs sm:text-sm text-neutral-700 font-light leading-relaxed max-w-md">
                    {{ $spotlightDrop->description ?: ($dropProduct->description ? Str::limit(strip_tags($dropProduct->description), 150) : 'Rilisan eksklusif dengan alokasi kuota terbatas.') }}
                </p>

                <div class="grid grid-cols-2 gap-6 py-4 border-y border-[#D9CEBE] max-w-sm">
                    <div>
                        <span class="block text-[10px] uppercase tracking-[0.2em] text-neutral-500">Kuota Tersisa</span>
                        <strong class="font-sans tabular-nums text-xl font-semibold text-neutral-950">{{ $remainingQuota }} pcs</strong>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase tracking-[0.2em] text-neutral-500">Harga Rilis</span>
                        <strong class="font-sans tabular-nums text-xl font-semibold text-[#8A4F35]">{{ \App\Modules\Shared\Money\Money::format($dropProduct->min_price) }}</strong>
                    </div>
                </div>

                <div>
                    <a href="{{ route('shop.product', ['slug' => $dropProduct->slug, 'variant' => $dropItem->sku?->sku_code]) }}"
                        class="inline-flex items-center gap-3 bg-neutral-950 hover:bg-[#BA805E] text-white px-8 py-3.5 text-[11px] font-semibold uppercase tracking-[0.2em] transition-colors">
                        <span>Lihat Rilisan Drop</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif
    @endif

    <!-- 7. PANDUAN UKURAN — FLUID ATELIER FIT MIRROR (Real Studio Model, Open Layout) -->
    <section id="fit-helper" class="mx-auto max-w-[1280px] px-4 sm:px-8 py-16 sm:py-24 scroll-mt-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <!-- Left: Open Controls (No Heavy Box) -->
            <div class="lg:col-span-6 space-y-7">
                <div class="space-y-2">
                    <span class="text-[10px] uppercase tracking-[0.28em] text-[#BA805E] font-semibold">Fit Concierge</span>
                    <h2 class="font-serif text-[clamp(2rem,3.6vw,3rem)] font-medium text-neutral-950 leading-[1.08]">
                        Cek Jatuh Panjang Outer
                    </h2>
                    <p class="text-xs sm:text-sm text-neutral-600 font-light leading-relaxed max-w-md">
                        Geser tinggi badan dan pilih gaya potongan untuk melihat jatuhnya ujung outer pada foto model studio.
                    </p>
                </div>

                <!-- Live Height & Recommended Length -->
                <div class="space-y-6 pt-2">
                    <div class="flex items-end justify-between gap-4 border-b border-[#E6DDD0] pb-5">
                        <div>
                            <span class="text-[10px] uppercase tracking-[0.2em] text-neutral-500 block">Tinggi Badan Anda</span>
                            <div class="flex items-baseline gap-1.5 mt-1">
                                <span class="font-sans tabular-nums text-4xl sm:text-5xl font-semibold tracking-tight text-neutral-950" id="fit-height-number">158</span>
                                <span class="text-sm font-medium text-[#BA805E]">cm</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] uppercase tracking-[0.2em] text-neutral-500 block">Panjang Ideal</span>
                            <span class="font-sans tabular-nums text-3xl sm:text-4xl font-semibold tracking-tight text-[#BA805E] mt-1 block" id="fit-result-length">110 cm</span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <input
                            type="range"
                            id="fit-range-slider"
                            min="148"
                            max="175"
                            value="158"
                            aria-label="Tinggi badan dalam sentimeter"
                            oninput="onFitSliderChange(this.value)"
                            class="w-full h-1 bg-[#DED2C2] rounded-full appearance-none cursor-pointer accent-[#BA805E]"
                        >
                        <div class="flex justify-between text-[10px] tabular-nums text-neutral-400">
                            <span>148 cm</span>
                            <span>155 cm</span>
                            <span>162 cm</span>
                            <span>170 cm</span>
                            <span>175 cm</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-xs" id="fit-buttons">
                        <button type="button" onclick="setFitSlider(152)" class="fit-btn px-4 py-2 border border-[#DFD2C0] bg-transparent hover:border-neutral-900 font-medium transition-all text-neutral-700 cursor-pointer">
                            150–155 cm
                        </button>
                        <button type="button" onclick="setFitSlider(158)" class="fit-btn px-4 py-2 border border-neutral-950 bg-neutral-950 text-white font-medium transition-all cursor-pointer">
                            156–160 cm
                        </button>
                        <button type="button" onclick="setFitSlider(163)" class="fit-btn px-4 py-2 border border-[#DFD2C0] bg-transparent hover:border-neutral-900 font-medium transition-all text-neutral-700 cursor-pointer">
                            161–165 cm
                        </button>
                        <button type="button" onclick="setFitSlider(168)" class="fit-btn px-4 py-2 border border-[#DFD2C0] bg-transparent hover:border-neutral-900 font-medium transition-all text-neutral-700 cursor-pointer">
                            166+ cm
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                        <span class="text-[11px] uppercase tracking-wider text-neutral-500">Gaya Potongan</span>
                        <div class="inline-flex border border-[#DFD2C0] text-[11px]" id="fit-style-tabs">
                            <button type="button" onclick="setFitStyle('regular', this)" class="fit-style-btn px-4 py-1.5 bg-neutral-950 text-white font-semibold transition-colors">Pas Santun</button>
                            <button type="button" onclick="setFitStyle('relaxed', this)" class="fit-style-btn px-4 py-1.5 text-neutral-600 hover:text-neutral-950 font-medium transition-colors">Longgar / Layering</button>
                        </div>
                    </div>
                </div>

                <div class="text-[11px] text-neutral-500 flex flex-wrap items-center justify-between gap-2 pt-1">
                    <span>Ukur dari bahu tertinggi lurus ke bawah.</span>
                    <span class="text-[#8A4F35] font-medium" id="fit-chest-tip">All Size muat LD s/d 116 cm</span>
                </div>
            </div>

            <!-- Right: Real Studio Model Arch + Clean Hairline Insights -->
            <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-[210px_1fr] gap-8 items-center">
                <!-- Real Studio Model Proportion Mirror -->
                <div class="relative h-[320px] sm:h-[360px] bg-gradient-to-b from-[#EFE6D9] to-[#F7F3EC] flex items-end justify-center pt-6 overflow-hidden select-none">
                    <span id="fit-avatar-silhouette-badge" class="absolute top-3 left-3 z-20 whitespace-nowrap bg-white/95 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.18em] text-[#8A4F35]">
                        Proportional Chic
                    </span>

                    <div class="absolute inset-y-0 left-3 z-10 pointer-events-none text-[9px] font-mono text-neutral-500/80">
                        <span class="absolute left-0 border-t border-neutral-400/50 pl-1" style="top: 60%;">Lutut</span>
                        <span class="absolute left-0 border-t border-neutral-400/50 pl-1" style="top: 72%;">Betis</span>
                        <span class="absolute left-0 border-t border-neutral-400/50 pl-1" style="top: 84%;">Mata kaki</span>
                    </div>

                    <img
                        src="/images/models/model-a-2-front.webp"
                        alt="Model referensi proporsi panjang outer MOZÉRA"
                        loading="lazy"
                        class="relative z-10 h-[92%] w-auto object-contain object-bottom pointer-events-none"
                    >

                    <div id="fit-hemline-bar" class="absolute inset-x-0 z-20 border-t-2 border-dashed border-[#BA805E] transition-all duration-300 flex items-center justify-end pr-2.5" style="top: 71%;">
                        <span id="fit-hemline-tag" class="-mt-5 bg-[#BA805E] text-white font-mono text-[10px] font-bold px-2 py-0.5 tabular-nums">
                            110 cm
                        </span>
                    </div>
                </div>

                <!-- Clean Hairline Breakdown -->
                <div class="space-y-6">
                    <div class="divide-y divide-[#E6DDD0] border-y border-[#E6DDD0]">
                        <div class="py-3.5 space-y-0.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] uppercase tracking-[0.18em] text-neutral-500">Jatuh Baju</span>
                                <span class="text-xs font-semibold text-neutral-950" id="fit-insight-hemline">Midi Santun</span>
                            </div>
                            <p class="text-[11px] text-neutral-600 font-light leading-relaxed" id="fit-result-desc">Panjang midi ideal di pertengahan betis.</p>
                        </div>
                        <div class="py-3.5 space-y-0.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] uppercase tracking-[0.18em] text-neutral-500">Padanan Hijab</span>
                                <span class="text-xs font-semibold text-neutral-950" id="fit-insight-hijab">Voal 120x120</span>
                            </div>
                            <p class="text-[11px] text-neutral-600 font-light">Menutup dada proporsional &amp; rapi.</p>
                        </div>
                        <div class="py-3.5 space-y-0.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] uppercase tracking-[0.18em] text-neutral-500">Alas Kaki</span>
                                <span class="text-xs font-semibold text-neutral-950" id="fit-insight-shoes">Mules / Kitten Heels</span>
                            </div>
                            <p class="text-[11px] text-neutral-600 font-light" id="fit-shoes-desc">Proporsi jatuh semakin seimbang.</p>
                        </div>
                    </div>

                    <span id="fit-hemline-label" class="hidden"></span>

                    <div class="space-y-3">
                        <p class="text-[11px] text-neutral-500 font-light" id="fit-hemline-summary">Semua outer MOZÉRA wudhu-friendly &amp; tidak menyapu lantai.</p>
                        <a
                            id="fit-cta-btn"
                            href="{{ route('shop.catalog', ['category' => 'outerwear']) }}"
                            class="w-full min-h-[44px] px-6 py-3.5 bg-neutral-950 hover:bg-[#BA805E] text-white text-[11px] font-semibold uppercase tracking-[0.18em] transition-colors inline-flex items-center justify-center gap-2 cursor-pointer"
                        >
                            <span id="fit-cta-text">Lihat Outer (158 cm)</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. QUIET LUXURY SERVICE & FAQ (Open Editorial Split) -->
    <section aria-label="Informasi Belanja" class="border-t border-[#EAE1D5] bg-[#F6F1E9]/60">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-8 py-16 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
            <div class="lg:col-span-4 space-y-3">
                <span class="text-[10px] uppercase tracking-[0.28em] font-semibold text-[#BA805E]">Layanan Pelanggan</span>
                <h2 class="font-serif text-3xl font-medium text-neutral-950 leading-tight">
                    Informasi Belanja &amp; Pengiriman
                </h2>
                <p class="text-xs sm:text-sm text-neutral-600 font-light leading-relaxed">
                    Butuh mengecek resi atau menukar ukuran? Semua bisa dilakukan langsung tanpa menunggu antrean.
                </p>
                <div class="pt-3 flex flex-wrap gap-4 text-xs font-medium text-neutral-900">
                    <a href="{{ route('shop.tracking') }}" class="underline underline-offset-4 hover:text-[#BA805E]">Lacak Pesanan</a>
                    <a href="{{ route('shop.returns') }}" class="underline underline-offset-4 hover:text-[#BA805E]">Ajukan Retur</a>
                    <a href="{{ route('shop.help') }}" class="underline underline-offset-4 hover:text-[#BA805E]">Pusat Bantuan</a>
                </div>
            </div>

            <div class="lg:col-span-8 divide-y divide-[#DFD5C7] border-y border-[#DFD5C7] text-xs sm:text-sm">
                <details class="group py-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between font-medium text-neutral-900">
                        <span>Bagaimana perbedaan produk Ready Stock dan Pre-Order?</span>
                        <span class="text-neutral-400 group-open:rotate-180 transition-transform">&darr;</span>
                    </summary>
                    <p class="mt-2.5 text-xs text-neutral-600 font-light leading-relaxed">Produk <strong>Ready Stock</strong> langsung diproses dan dikirim di hari kerja yang sama atau berikutnya. Produk <strong>Pre-Order</strong> dijahit sesuai estimasi hari kerja yang tertera di halaman produk.</p>
                </details>
                <details class="group py-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between font-medium text-neutral-900">
                        <span>Apakah bisa tukar ukuran jika kurang pas?</span>
                        <span class="text-neutral-400 group-open:rotate-180 transition-transform">&darr;</span>
                    </summary>
                    <p class="mt-2.5 text-xs text-neutral-600 font-light leading-relaxed">Bisa. Anda dapat mengajukan penukaran melalui halaman <a href="{{ route('shop.returns') }}" class="underline text-[#8A4F35]">Ajukan Retur</a> setelah pesanan berstatus terkirim, selama label produk masih terpasang rapi.</p>
                </details>
                <details class="group py-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between font-medium text-neutral-900">
                        <span>Metode pembayaran apa saja yang didukung?</span>
                        <span class="text-neutral-400 group-open:rotate-180 transition-transform">&darr;</span>
                    </summary>
                    <p class="mt-2.5 text-xs text-neutral-600 font-light leading-relaxed">Pembayaran diproses otomatis dan terenkripsi melalui QRIS, Virtual Account (BCA, Mandiri, BNI, BRI), serta Kartu Kredit/Debit.</p>
                </details>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
(function() {
    // 1. HERO CAMPAIGN CAROUSEL
    const heroSlides = document.querySelectorAll('[data-hero-slide]');
    const heroDots = document.querySelectorAll('[data-hero-dot]');
    const heroNum = document.getElementById('hero-current-num');
    const heroEl = document.getElementById('campaign-hero');
    let heroIdx = 0;
    let heroTimer = null;

    window.goToHeroSlide = function(idx) {
        if (!heroSlides.length) return;
        heroIdx = (idx + heroSlides.length) % heroSlides.length;
        heroSlides.forEach((el, i) => {
            const active = i === heroIdx;
            el.classList.toggle('is-active', active);
            el.classList.toggle('opacity-100', active);
            el.classList.toggle('z-10', active);
            el.classList.toggle('pointer-events-auto', active);
            el.classList.toggle('opacity-0', !active);
            el.classList.toggle('z-0', !active);
            el.classList.toggle('pointer-events-none', !active);
            el.setAttribute('aria-hidden', active ? 'false' : 'true');
        });
        heroDots.forEach((dot, i) => {
            dot.className = 'hero-dot h-[2px] transition-all duration-300 cursor-pointer ' +
                (i === heroIdx ? 'w-10 bg-white' : 'w-5 bg-white/35 hover:bg-white/70');
        });
        if (heroNum) heroNum.textContent = String(heroIdx + 1).padStart(2, '0');
    };

    window.stepHeroSlide = function(delta) {
        window.goToHeroSlide(heroIdx + delta);
        resetHeroAutoplay();
    };

    function resetHeroAutoplay() {
        if (heroTimer) clearInterval(heroTimer);
        if (heroSlides.length > 1) {
            heroTimer = setInterval(() => window.goToHeroSlide(heroIdx + 1), 6500);
        }
    }

    if (heroEl && heroSlides.length > 1) {
        resetHeroAutoplay();
        heroEl.addEventListener('mouseenter', () => heroTimer && clearInterval(heroTimer));
        heroEl.addEventListener('mouseleave', resetHeroAutoplay);
        let touchStartX = 0;
        heroEl.addEventListener('touchstart', e => { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
        heroEl.addEventListener('touchend', e => {
            const diff = e.changedTouches[0].screenX - touchStartX;
            if (Math.abs(diff) > 45) window.stepHeroSlide(diff < 0 ? 1 : -1);
        }, { passive: true });
    }

    // 2. NEW ARRIVALS EDITORIAL SPREAD SWITCHER
    window.selectNewArrival = function(idx) {
        const tabs = document.querySelectorAll('[data-na-tab]');
        const tab = tabs[idx];
        if (!tab) return;
        tabs.forEach((t, i) => {
            const active = i === idx;
            t.className = 'na-tab w-full py-4 flex items-center justify-between gap-4 text-left transition-all cursor-pointer group ' +
                (active ? 'text-neutral-950' : 'text-neutral-400 hover:text-neutral-800');
            const num = t.querySelector('span');
            if (num) num.className = 'font-mono text-[11px] ' + (active ? 'text-[#BA805E]' : 'text-neutral-400');
        });
        const setTxt = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
        setTxt('na-title', tab.dataset.name);
        setTxt('na-desc', tab.dataset.desc);
        setTxt('na-price', tab.dataset.price);
        setTxt('na-meta', tab.dataset.meta);
        const img = document.getElementById('na-img');
        if (img) { img.src = tab.dataset.img; img.alt = tab.dataset.name; }
        const cta = document.getElementById('na-cta');
        if (cta) cta.href = tab.dataset.url;
        const link = document.getElementById('na-img-link');
        if (link) link.href = tab.dataset.url;
        const po = document.getElementById('na-po-badge');
        if (po) po.classList.toggle('hidden', tab.dataset.po !== '1');
    };

    // 3. PANDUAN UKURAN
    function getFitProfile(height) {
        height = parseInt(height);
        if (height <= 154) {
            return {
                length: 105,
                hemlinePercent: 79,
                silhouette: 'Petite Modest',
                insightHemline: 'Maxi Semampai',
                desc: 'Jatuh pas di atas mata kaki, memberi siluet semampai tanpa perlu dipotong.',
                hijab: 'Voal 120x120 Segitiga',
                shoes: 'Flats / Heels 3–5 cm',
                shoesDesc: 'Beri siluet kaki lebih jenjang dan anggun saat melangkah.',
                presetIdx: 0
            };
        } else if (height <= 160) {
            return {
                length: 110,
                hemlinePercent: 71,
                silhouette: 'Proportional Chic',
                insightHemline: 'Midi Santun',
                desc: 'Panjang midi ideal di pertengahan betis, sangat leluasa saat berjalan aktif.',
                hijab: 'Voal 120x120 Dada',
                shoes: 'Mules / Kitten Heels',
                shoesDesc: 'Proporsi jatuh baju sangat seimbang dan proporsional.',
                presetIdx: 1
            };
        } else if (height <= 165) {
            return {
                length: 115,
                hemlinePercent: 65,
                silhouette: 'Semampai Couture',
                insightHemline: 'Midi Semampai',
                desc: 'Jatuh proporsional 10 cm di bawah lutut, siluet semampai dan rapi berwibawa.',
                hijab: 'Voal Drape Menutup',
                shoes: 'Pointed Flats / Loafers',
                shoesDesc: 'Tampilan rapi dan berkelas untuk acara semi-formal.',
                presetIdx: 2
            };
        } else {
            return {
                length: 120,
                hemlinePercent: 60,
                silhouette: 'Tall Effortless',
                insightHemline: 'Knee Midi Chic',
                desc: 'Tampilan layering elegan tepat di sekitar lutut, cocok dipadu celana kulot.',
                hijab: 'Voal Square Santun',
                shoes: 'Mules / Sneakers Minimalis',
                shoesDesc: 'Sangat santai dan nyaman untuk mobilitas tinggi.',
                presetIdx: 3
            };
        }
    }

    let currentFitStyle = 'regular';
    let currentFitHeight = 158;

    window.setFitStyle = function(style, btn) {
        currentFitStyle = style;
        document.querySelectorAll('.fit-style-btn').forEach(b => {
            b.className = 'fit-style-btn px-4 py-1.5 text-neutral-600 hover:text-neutral-950 font-medium transition-colors';
        });
        if (btn) {
            btn.className = 'fit-style-btn px-4 py-1.5 bg-neutral-950 text-white font-semibold transition-colors';
        }
        const tip = document.getElementById('fit-chest-tip');
        if (tip) {
            tip.textContent = style === 'relaxed'
                ? 'Pilih siluet Kimono / Oversized (LD 116–124 cm)'
                : 'All Size muat LD s/d 116 cm';
        }
        window.onFitSliderChange(currentFitHeight);
    };

    window.onFitSliderChange = function(heightVal) {
        currentFitHeight = parseInt(heightVal);
        const profile = getFitProfile(heightVal);
        const recLength = currentFitStyle === 'relaxed' ? profile.length + 5 : profile.length;
        const hemlinePct = Math.min(84, profile.hemlinePercent + (currentFitStyle === 'relaxed' ? 4 : 0));

        const numEl = document.getElementById('fit-height-number');
        if (numEl) numEl.textContent = heightVal;

        const lenEl = document.getElementById('fit-result-length');
        if (lenEl) lenEl.textContent = recLength + ' cm';

        const descEl = document.getElementById('fit-result-desc');
        if (descEl) descEl.textContent = profile.desc;

        const badgeEl = document.getElementById('fit-avatar-silhouette-badge');
        if (badgeEl) badgeEl.textContent = profile.silhouette;

        const hemlineTag = document.getElementById('fit-hemline-tag');
        if (hemlineTag) hemlineTag.textContent = recLength + ' cm';

        const insightHemline = document.getElementById('fit-insight-hemline');
        if (insightHemline) insightHemline.textContent = profile.insightHemline;

        const insightHijab = document.getElementById('fit-insight-hijab');
        if (insightHijab) insightHijab.textContent = profile.hijab;

        const insightShoes = document.getElementById('fit-insight-shoes');
        if (insightShoes) insightShoes.textContent = profile.shoes;

        const shoesDesc = document.getElementById('fit-shoes-desc');
        if (shoesDesc) shoesDesc.textContent = profile.shoesDesc;

        const hemlineBar = document.getElementById('fit-hemline-bar');
        if (hemlineBar) {
            hemlineBar.style.top = hemlinePct + '%';
        }

        const ctaText = document.getElementById('fit-cta-text');
        if (ctaText) ctaText.textContent = `Lihat Outer (${heightVal} cm)`;

        const buttons = document.querySelectorAll('#fit-buttons .fit-btn');
        buttons.forEach((b, idx) => {
            if (idx === profile.presetIdx) {
                b.className = 'fit-btn px-4 py-2 border border-neutral-950 bg-neutral-950 text-white font-medium transition-all whitespace-nowrap cursor-pointer';
            } else {
                b.className = 'fit-btn px-4 py-2 border border-[#DFD2C0] bg-transparent hover:border-neutral-900 font-medium transition-all text-neutral-700 whitespace-nowrap cursor-pointer';
            }
        });
    };

    window.setFitSlider = function(heightVal) {
        const slider = document.getElementById('fit-range-slider');
        if (slider) slider.value = heightVal;
        window.onFitSliderChange(heightVal);
    };

    window.setFitHeight = function(btn, length) {
        let heightApprox = 158;
        if (length <= 105) heightApprox = 152;
        else if (length <= 110) heightApprox = 158;
        else if (length <= 115) heightApprox = 163;
        else heightApprox = 168;
        window.setFitSlider(heightApprox);
    };

    document.addEventListener('DOMContentLoaded', function() {
        window.onFitSliderChange(158);
    });
})();
</script>
@endpush
