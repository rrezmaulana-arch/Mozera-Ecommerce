<!DOCTYPE html>
<html lang="id" class="h-full bg-[#0b0b0d] text-neutral-100 antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MOZÉRA ERP')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-[#0b0b0d] text-neutral-200 font-sans flex flex-col antialiased selection:bg-[#BA805E] selection:text-white">
    @php
        $role = auth()->user()->role ?? 'owner';
        $isOwner = $role === 'owner';
        $canStore = in_array($role, ['owner', 'store_admin']);
        $canCrm = in_array($role, ['owner', 'crm_marketer']);

        // Determine active Odoo-style App Module
        $activeApp = match (true) {
            request()->routeIs('admin.finance*') => 'finance',
            request()->routeIs('admin.crm*') => 'crm',
            request()->routeIs('admin.store.products*', 'admin.store.reviews*') => 'catalog',
            request()->routeIs('admin.store.slides*', 'admin.store.looks*', 'admin.store.series*', 'admin.store.drops*') => 'website',
            request()->routeIs('admin.store.orders*', 'admin.store.returns*', 'admin.store.vouchers*') => 'sales',
            default => 'dashboard',
        };

        $apps = array_filter([
            'dashboard' => $isOwner ? ['label' => 'Dashboard', 'desc' => 'Ringkasan & Keputusan', 'route' => route('admin.dashboard'), 'color' => 'bg-[#BA805E]', 'items' => [
                ['label' => 'Ringkasan', 'route' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
            ]] : null,
            'sales' => $canStore ? ['label' => 'Sales', 'desc' => 'Pesanan, Retur, Voucher', 'route' => route('admin.store.orders.index'), 'color' => 'bg-blue-600', 'items' => [
                ['label' => 'Pesanan', 'route' => route('admin.store.orders.index'), 'active' => request()->routeIs('admin.store.orders*')],
                ['label' => 'Retur', 'route' => route('admin.store.returns.index'), 'active' => request()->routeIs('admin.store.returns*')],
                ['label' => 'Voucher', 'route' => route('admin.store.vouchers.index'), 'active' => request()->routeIs('admin.store.vouchers*')],
            ]] : null,
            'catalog' => $canStore ? ['label' => 'Catalog', 'desc' => 'Produk, Stok, Ulasan', 'route' => route('admin.store.products.index'), 'color' => 'bg-emerald-600', 'items' => [
                ['label' => 'Produk & Stok', 'route' => route('admin.store.products.index'), 'active' => request()->routeIs('admin.store.products.index', 'admin.store.products.show', 'admin.store.products.edit')],
                ['label' => 'Tambah Produk', 'route' => route('admin.store.products.create'), 'active' => request()->routeIs('admin.store.products.create')],
                ['label' => 'Ulasan Pembeli', 'route' => route('admin.store.reviews.index'), 'active' => request()->routeIs('admin.store.reviews*')],
            ]] : null,
            'website' => $canStore ? ['label' => 'Website', 'desc' => 'Hero, Lookbook, Koleksi, Drops', 'route' => route('admin.store.slides.index'), 'color' => 'bg-violet-600', 'items' => [
                ['label' => 'Banner Hero & Iklan', 'route' => route('admin.store.slides.index'), 'active' => request()->routeIs('admin.store.slides*')],
                ['label' => 'Try The Look', 'route' => route('admin.store.looks.index'), 'active' => request()->routeIs('admin.store.looks*')],
                ['label' => 'Koleksi & Banner', 'route' => route('admin.store.series.index'), 'active' => request()->routeIs('admin.store.series*')],
                ['label' => 'Drops & Waitlist', 'route' => route('admin.store.drops.index'), 'active' => request()->routeIs('admin.store.drops*')],
            ]] : null,
            'crm' => $canCrm ? ['label' => 'CRM', 'desc' => 'Pelanggan, RFM, Loyalitas', 'route' => route('admin.crm.customers.index'), 'color' => 'bg-cyan-600', 'items' => [
                ['label' => 'Pelanggan', 'route' => route('admin.crm.customers.index'), 'active' => request()->routeIs('admin.crm.customers*')],
                ['label' => 'Segmen RFM', 'route' => route('admin.crm.segments'), 'active' => request()->routeIs('admin.crm.segments*')],
                ['label' => 'Kampanye Email', 'route' => route('admin.crm.flows'), 'active' => request()->routeIs('admin.crm.flows*')],
                ['label' => 'Poin Loyalitas', 'route' => route('admin.crm.loyalty'), 'active' => request()->routeIs('admin.crm.loyalty*')],
                ['label' => 'Afiliasi', 'route' => route('admin.crm.affiliates'), 'active' => request()->routeIs('admin.crm.affiliates*')],
                ['label' => 'UU PDP', 'route' => route('admin.crm.dsr'), 'active' => request()->routeIs('admin.crm.dsr*')],
            ]] : null,
            'finance' => $isOwner ? ['label' => 'Accounting', 'desc' => 'Omzet, HPP & Margin', 'route' => route('admin.finance.index'), 'color' => 'bg-amber-600', 'items' => [
                ['label' => 'Margin & Laba Kotor', 'route' => route('admin.finance.index'), 'active' => request()->routeIs('admin.finance*')],
            ]] : null,
        ]);

        $currentAppMeta = $apps[$activeApp] ?? reset($apps);
    @endphp

    <!-- ODOO-STYLE TOP WORKSPACE BAR -->
    <header class="sticky top-0 z-40 h-14 bg-[#141418] border-b border-neutral-800 px-3 sm:px-5 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
            <!-- 9-Dot App Switcher -->
            <button
                type="button"
                onclick="toggleAppSwitcher()"
                aria-label="Buka Menu Aplikasi ERP"
                title="Buka Menu Aplikasi (Apps)"
                class="grid size-9 shrink-0 place-items-center rounded-lg text-neutral-300 hover:bg-neutral-800 hover:text-white transition-colors cursor-pointer"
            >
                <svg class="size-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4h4v4H4V4zm6 0h4v4h-4V4zm6 0h4v4h-4V4zM4 10h4v4H4v-4zm6 0h4v4h-4v-4zm6 0h4v4h-4v-4zM4 16h4v4H4v-4zm6 0h4v4h-4v-4zm6 0h4v4h-4v-4z"/></svg>
            </button>

            <!-- Active Module Title -->
            <a href="{{ $currentAppMeta['route'] }}" class="flex items-center gap-2 shrink-0 pr-2 border-r border-neutral-800">
                <span class="size-2.5 rounded-sm {{ $currentAppMeta['color'] }}"></span>
                <span class="font-bold text-sm tracking-wide text-white">{{ $currentAppMeta['label'] }}</span>
            </a>

            <!-- Module Sub-Menu Links (Horizontal like Odoo) -->
            <nav aria-label="Menu modul aktif" class="hidden md:flex items-center gap-1 overflow-x-auto text-xs custom-scrollbar">
                @foreach($currentAppMeta['items'] as $item)
                    <a href="{{ $item['route'] }}"
                        class="whitespace-nowrap px-3 py-1.5 rounded-lg font-medium transition-colors {{ $item['active'] ? 'bg-neutral-800 text-white font-semibold' : 'text-neutral-400 hover:text-white hover:bg-neutral-800/50' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>

        <!-- Right Controls -->
        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            @if(app()->environment('local') && config('app.demo_login', false))
                <div class="hidden xl:flex items-center gap-1 bg-neutral-900 border border-neutral-800 px-2 py-1 rounded-lg">
                    @php $allUsers = \App\Models\User::where('is_active', true)->whereIn('role', ['owner', 'store_admin', 'crm_marketer'])->get(); @endphp
                    @foreach($allUsers as $u)
                        <form action="{{ route('admin.quick-login', $u->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-[10px] px-2 py-0.5 rounded transition-all cursor-pointer {{ auth()->id() === $u->id ? 'bg-[#BA805E] text-white font-bold' : 'text-neutral-400 hover:text-white' }}" title="{{ $u->name }}">
                                {{ ucfirst(explode('_', $u->role)[0]) }}
                            </button>
                        </form>
                    @endforeach
                </div>
            @endif

            <a href="{{ route('shop.home') }}" target="_blank" class="px-2.5 py-1.5 rounded-lg border border-neutral-700/80 bg-neutral-800/60 hover:bg-neutral-700 text-white text-xs font-semibold flex items-center gap-1.5 transition-colors">
                <span class="hidden sm:inline">Lihat Toko</span>
                <svg class="w-3.5 h-3.5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>

            <div class="flex items-center gap-2 pl-2 border-l border-neutral-800">
                <div class="w-7 h-7 rounded-md bg-[#BA805E]/20 text-[#DCC3AD] border border-[#BA805E]/30 flex items-center justify-center font-bold text-xs">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <span class="hidden lg:inline text-xs font-medium text-neutral-300 max-w-[110px] truncate">{{ auth()->user()->name ?? 'Staf' }}</span>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Keluar" class="text-neutral-400 hover:text-rose-400 p-1.5 rounded-lg hover:bg-neutral-800 transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Mobile Sub-Menu Bar -->
    <div class="md:hidden border-b border-neutral-800 bg-[#101014] px-3 py-2 flex items-center gap-1.5 overflow-x-auto text-xs custom-scrollbar">
        @foreach($currentAppMeta['items'] as $item)
            <a href="{{ $item['route'] }}"
                class="whitespace-nowrap px-3 py-1 rounded-lg font-medium {{ $item['active'] ? 'bg-neutral-800 text-white font-semibold' : 'text-neutral-400' }}">
                {{ $item['label'] }}
            </a>
        @endforeach
    </div>

    <!-- ODOO APP SWITCHER OVERLAY -->
    <div id="erp-app-switcher" class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-md flex items-center justify-center p-4" onclick="if(event.target===this) toggleAppSwitcher()">
        <div class="w-full max-w-3xl rounded-2xl border border-neutral-800 bg-[#141418] p-6 sm:p-8 shadow-2xl space-y-6">
            <div class="flex items-center justify-between border-b border-neutral-800 pb-4">
                <div>
                    <span class="font-bold tracking-[0.22em] text-sm text-white">MOZÉRA ERP</span>
                    <p class="text-xs text-neutral-400 mt-0.5">Pilih modul aplikasi untuk berpindah ruang kerja</p>
                </div>
                <button type="button" onclick="toggleAppSwitcher()" class="p-2 text-neutral-400 hover:text-white cursor-pointer text-lg">&times;</button>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @foreach($apps as $key => $app)
                    <a href="{{ $app['route'] }}" class="group rounded-xl border {{ $activeApp === $key ? 'border-[#BA805E] bg-[#1C1816]' : 'border-neutral-800 bg-[#0e0e11] hover:border-neutral-600' }} p-4 transition-all flex flex-col gap-3">
                        <div class="flex items-center justify-between">
                            <span class="size-9 rounded-lg {{ $app['color'] }} text-white font-bold text-sm grid place-items-center shadow-sm">
                                {{ strtoupper(substr($app['label'], 0, 1)) }}
                            </span>
                            @if($activeApp === $key)
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#DCC3AD]">Aktif</span>
                            @endif
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white group-hover:text-[#DCC3AD]">{{ $app['label'] }}</p>
                            <p class="text-[11px] text-neutral-400 mt-0.5">{{ $app['desc'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Page Control Header (Breadcrumbs / Title like Odoo Control Panel) -->
    <div class="border-b border-neutral-800/80 bg-[#0f0f12] px-4 sm:px-6 lg:px-8 py-3.5">
        <div class="max-w-[1440px] mx-auto flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h1 class="text-sm sm:text-base font-bold text-white">@yield('page_title', 'Dashboard')</h1>
                <p class="text-[11px] text-neutral-400">@yield('page_subtitle', 'MOZÉRA ERP Workspace')</p>
            </div>
            <div class="flex items-center gap-2">
                @yield('page_actions')
            </div>
        </div>
    </div>

    <!-- Main Full-Width Workspace -->
    <main class="flex-1 p-4 sm:p-6 lg:p-8 bg-[#0b0b0d]">
        <div class="max-w-[1440px] mx-auto space-y-6">
            @if(session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-950/40 border border-emerald-500/40 text-emerald-300 text-xs sm:text-sm flex items-center gap-3">
                    <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="p-3.5 rounded-xl bg-rose-950/40 border border-rose-500/40 text-rose-300 text-xs sm:text-sm flex items-center gap-3">
                    <svg class="w-4 h-4 text-rose-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if(session('info'))
                <div class="p-3.5 rounded-xl bg-blue-950/40 border border-blue-500/40 text-blue-300 text-xs sm:text-sm flex items-center gap-3">
                    <svg class="w-4 h-4 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script>
        function toggleAppSwitcher() {
            document.getElementById('erp-app-switcher')?.classList.toggle('hidden');
        }
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') document.getElementById('erp-app-switcher')?.classList.add('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>
