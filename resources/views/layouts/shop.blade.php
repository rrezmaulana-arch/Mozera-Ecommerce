<!DOCTYPE html>
<html lang="id" class="h-full bg-[#FAF9F6] text-neutral-800 antialiased selection:bg-neutral-900 selection:text-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MOZÉRA — Timeless Modest Wear & Premium Outerwear')</title>
    <meta name="description" content="@yield('meta_description', 'Koleksi modest fashion wanita Indonesia: outerwear kimono, trench linen, dan busana santun modern dari MOZÉRA.')">
    @if(request()->routeIs('shop.catalog') && (request()->filled('search') || request()->filled('sort')))
        <meta name="robots" content="noindex, follow">
        <link rel="canonical" href="{{ route('shop.catalog', array_filter(request()->only(['category', 'series']))) }}">
    @elseif(request()->routeIs('shop.catalog'))
        <link rel="canonical" href="{{ route('shop.catalog', array_filter(request()->only(['category', 'series', 'page']))) }}">
    @elseif(request()->routeIs('shop.home', 'shop.product', 'shop.help'))
        <link rel="canonical" href="{{ url()->current() }}">
    @else
        <meta name="robots" content="noindex, follow">
    @endif
    <meta property="og:site_name" content="MOZÉRA">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', 'MOZÉRA — Timeless Modest Wear & Premium Outerwear')">
    <meta property="og:description" content="@yield('meta_description', 'Koleksi modest fashion wanita Indonesia: outerwear kimono, trench linen, dan busana santun modern dari MOZÉRA.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', url('/images/try-the-look/look2-sept-trench.webp'))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'MOZÉRA — Timeless Modest Wear & Premium Outerwear')">
    <meta name="twitter:description" content="@yield('meta_description', 'Koleksi modest fashion wanita Indonesia: outerwear kimono dan trench linen premium.')">
    <meta name="twitter:image" content="@yield('og_image', url('/images/try-the-look/look2-sept-trench.webp'))">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen flex flex-col bg-[#FAF9F6] text-neutral-900">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:z-[60] focus:bg-white focus:p-3">Langsung ke konten</a>
    <header class="sticky top-0 z-50 border-b border-stone-200 bg-[#FAF9F6]">
        <div class="mx-auto grid h-16 max-w-[1280px] grid-cols-[1fr_auto_1fr] items-center px-3 sm:px-8">
            @php
                $storeLinks = [
                    'Shop' => route('shop.catalog'),
                    'Try The Look' => route('shop.home') . '#try-the-look',
                    'Bantuan' => route('shop.help'),
                ];
            @endphp
            <nav aria-label="Navigasi utama" class="hidden items-center gap-6 text-[11px] uppercase tracking-[0.18em] font-medium text-neutral-700 md:flex lg:gap-8">
                @foreach($storeLinks as $label => $url)
                    <a href="{{ $url }}" class="inline-flex min-h-11 items-center whitespace-nowrap hover:text-neutral-950 underline-offset-4 hover:underline transition-colors" @if(url()->current() === $url) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <details id="store-navigation" class="relative justify-self-start md:hidden">
                <summary class="flex min-h-11 cursor-pointer list-none items-center gap-2 px-1 text-sm [&::-webkit-details-marker]:hidden">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-width="1.5" d="M3 8h18M3 16h18"/></svg>
                    Menu
                </summary>
                <nav aria-label="Store menu" class="absolute -left-1 top-full z-50 mt-2 grid max-h-[75vh] w-[min(18rem,90vw)] overflow-y-auto border border-stone-200 bg-[#FAF9F6] p-3 text-sm shadow-lg">
                    @foreach($storeLinks as $label => $url)
                        <a href="{{ $url }}" class="px-3 py-3 hover:bg-stone-100">{{ $label }}</a>
                    @endforeach
                </nav>
            </details>
            <a href="{{ route('shop.home') }}" aria-label="MOZÉRA, beranda" class="font-serif text-2xl tracking-[.15em] sm:text-3xl">MOZÉRA</a>
            @php
                $cartCount = \App\Modules\Store\Models\Cart::where('session_id', session()->getId())->withCount('items')->first()?->items_count ?? 0;
            @endphp
            <div class="flex items-center justify-self-end">
                <a href="{{ route('shop.catalog') }}#cari-produk" data-catalog-search aria-label="Cari produk" class="grid size-11 place-items-center hover:bg-stone-100">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-width="1.5" stroke-linecap="round" d="m21 21-4.6-4.6m2.6-5.9a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z"/></svg>
                </a>
                <button type="button" onclick="toggleWishlistDrawer()" aria-label="Wishlist favorit" class="relative grid size-11 place-items-center hover:bg-stone-100 cursor-pointer">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-width="1.5" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                    <span id="wishlist-header-count" class="hidden absolute right-0 top-0 min-w-4 bg-[#BA805E] px-1 text-center text-[10px] font-semibold text-white">0</span>
                </button>
                <a href="{{ route('shop.cart') }}" aria-label="Keranjang, {{ $cartCount }} produk" class="relative grid size-11 place-items-center hover:bg-stone-100">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-width="1.5" stroke-linejoin="round" d="M4.5 8h15l1.5 13H3L4.5 8ZM8 10V6a4 4 0 0 1 8 0v4"/></svg>
                    @if($cartCount > 0)
                        <span class="absolute right-0 top-0 min-w-4 bg-neutral-950 px-1 text-center text-[10px] font-semibold text-white">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>
        </div>
    </header>

        <!-- Global Flash Alerts -->
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 w-full">
            @if(session('success'))
                <div class="my-4 p-4 border-l-2 border-emerald-700 bg-[#F4F8F4] text-emerald-950 text-xs sm:text-sm flex items-center gap-3">
                    <svg class="w-4 h-4 text-emerald-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="my-4 p-4 border-l-2 border-rose-700 bg-rose-50 text-rose-950 text-xs sm:text-sm flex items-center gap-3">
                    <svg class="w-4 h-4 text-rose-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        </div>

        <!-- Main Content -->
        <main id="konten" class="w-full pb-16 sm:pb-24">
            @yield('content')
        </main>

    <footer class="mt-auto border-t border-stone-200 bg-[#F0ECE4]">
        <div class="mx-auto grid max-w-[1280px] grid-cols-2 gap-8 px-5 py-12 sm:px-8 lg:grid-cols-[2fr_1fr_1fr]">
            <div class="col-span-2 lg:col-span-1">
                <a href="{{ route('shop.home') }}" class="font-serif text-3xl tracking-[.14em]">MOZÉRA</a>
                <p class="mt-3 max-w-xs text-sm leading-relaxed text-neutral-600">Outerwear bermotif dan scarf voal untuk padu padan sehari-hari.</p>
            </div>
            <div>
                <h2 class="mb-3 text-sm font-semibold">Belanja</h2>
                <ul class="space-y-2 text-sm text-neutral-700">
                    <li><a class="hover:underline" href="{{ route('shop.catalog') }}">Semua koleksi</a></li>
                    <li><a class="hover:underline" href="{{ route('shop.home') }}#try-the-look">Lookbook</a></li>
                </ul>
            </div>
            <div>
                <h2 class="mb-3 text-sm font-semibold">Bantuan</h2>
                <ul class="space-y-2 text-sm text-neutral-700">
                    <li><a class="hover:underline" href="{{ route('shop.tracking') }}">Lacak pesanan</a></li>
                    <li><a class="hover:underline" href="{{ route('shop.returns') }}">Ajukan retur</a></li>
                    <li><a class="hover:underline" href="{{ route('shop.home') }}#fit-helper">Panduan ukuran</a></li>
                    <li><a class="hover:underline" href="{{ route('shop.help') }}#pengiriman">Pengiriman dan pembayaran</a></li>
                </ul>
            </div>
        </div>
        <div class="mx-auto max-w-[1280px] border-t border-stone-300 px-5 py-4 text-xs text-neutral-600 sm:px-8">&copy; {{ date('Y') }} MOZÉRA</div>
    </footer>

    <!-- Wishlist Slide-Over Drawer -->
    <div id="wishlist-backdrop" onclick="toggleWishlistDrawer()" class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-xs"></div>
    <aside id="wishlist-drawer" aria-label="Daftar Favorit" class="fixed inset-y-0 right-0 z-50 w-[min(24rem,92vw)] translate-x-full bg-[#FAF9F6] border-l border-[#EAE1D5] shadow-2xl transition-transform duration-300 flex flex-col">
        <div class="flex items-center justify-between px-6 py-5 border-b border-[#EAE1D5]">
            <div>
                <span class="text-[10px] uppercase tracking-[0.22em] font-semibold text-[#BA805E] block">Favorit Anda</span>
                <h2 class="font-serif text-xl font-semibold text-neutral-950">Wishlist</h2>
            </div>
            <button type="button" onclick="toggleWishlistDrawer()" aria-label="Tutup Wishlist" class="p-2 text-lg text-neutral-500 hover:text-neutral-950 cursor-pointer">&times;</button>
        </div>
        <div id="wishlist-items" class="flex-1 overflow-y-auto p-6 space-y-4 text-xs"></div>
    </aside>

    <script>
        (function () {
            const KEY = 'mozera_wishlist_v1';
            function getList() {
                try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch { return []; }
            }
            function saveList(list) {
                localStorage.setItem(KEY, JSON.stringify(list));
                renderWishlist();
            }
            window.toggleWishlistItem = function (item) {
                let list = getList();
                const exists = list.some(x => x.slug === item.slug);
                list = exists ? list.filter(x => x.slug !== item.slug) : [item, ...list].slice(0, 20);
                saveList(list);
                return !exists;
            };
            window.toggleWishlistDrawer = function () {
                const drawer = document.getElementById('wishlist-drawer');
                const backdrop = document.getElementById('wishlist-backdrop');
                if (!drawer) return;
                const opening = drawer.classList.contains('translate-x-full');
                drawer.classList.toggle('translate-x-full', !opening);
                backdrop.classList.toggle('hidden', !opening);
                if (opening) renderWishlist();
            };
            function renderWishlist() {
                const list = getList();
                const badge = document.getElementById('wishlist-header-count');
                if (badge) {
                    badge.textContent = list.length;
                    badge.classList.toggle('hidden', list.length === 0);
                }
                const box = document.getElementById('wishlist-items');
                if (box) {
                    box.textContent = '';
                    if (!list.length) {
                        const empty = document.createElement('p');
                        empty.className = 'text-neutral-500 text-center py-12';
                        empty.textContent = 'Belum ada produk disimpan. Ketuk ikon hati pada produk favorit Anda.';
                        box.appendChild(empty);
                    } else {
                        const safeUrl = u => (typeof u === 'string' && (u.startsWith('/') || /^https?:\/\//i.test(u))) ? u : '#';
                        list.forEach(item => {
                            const row = document.createElement('div');
                            row.className = 'flex items-center gap-3.5 pb-4 border-b border-[#EAE1D5]';

                            const imgLink = document.createElement('a');
                            imgLink.href = safeUrl(item.url);
                            imgLink.className = 'w-16 h-20 bg-[#EFE7DB] shrink-0 flex items-end justify-center overflow-hidden';
                            const img = document.createElement('img');
                            img.src = safeUrl(item.image);
                            img.alt = String(item.name || '');
                            img.className = 'h-[92%] w-auto object-contain';
                            imgLink.appendChild(img);

                            const info = document.createElement('div');
                            info.className = 'flex-1 min-w-0';
                            const titleLink = document.createElement('a');
                            titleLink.href = safeUrl(item.url);
                            titleLink.className = 'font-serif text-sm font-semibold text-neutral-950 hover:text-[#BA805E] block truncate';
                            titleLink.textContent = String(item.name || '');

                            const price = document.createElement('p');
                            price.className = 'text-[11px] text-neutral-600 mt-0.5';
                            price.textContent = String(item.price || '');

                            const rmBtn = document.createElement('button');
                            rmBtn.type = 'button';
                            rmBtn.className = 'mt-1.5 text-[10px] uppercase tracking-wider text-rose-600 hover:underline cursor-pointer';
                            rmBtn.textContent = 'Hapus';
                            rmBtn.addEventListener('click', () => window.toggleWishlistItem({ slug: String(item.slug || '') }));

                            info.append(titleLink, price, rmBtn);
                            row.append(imgLink, info);
                            box.appendChild(row);
                        });
                    }
                }
                document.querySelectorAll('[data-wishlist-slug]').forEach(btn => {
                    const active = list.some(x => x.slug === btn.dataset.wishlistSlug);
                    btn.classList.toggle('text-[#BA805E]', active);
                    btn.classList.toggle('border-[#BA805E]', active);
                    const svg = btn.querySelector('svg');
                    if (svg) svg.setAttribute('fill', active ? 'currentColor' : 'none');
                });
            }
            document.addEventListener('DOMContentLoaded', renderWishlist);
        })();
    </script>
    <script>
        const navigation = document.getElementById('store-navigation');
        document.addEventListener('click', event => {
            if (!navigation.contains(event.target) || event.target.closest('#store-navigation a')) navigation.open = false;
        });
        navigation.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                navigation.open = false;
                navigation.querySelector('summary').focus();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
