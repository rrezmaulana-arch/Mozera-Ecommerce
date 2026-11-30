<!DOCTYPE html>
<html lang="id" class="h-full bg-[#09090b] text-neutral-100 antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MOZÉRA Admin')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-[#09090b] text-neutral-200 font-sans antialiased selection:bg-[#BA805E] selection:text-white">
    @php
        $role = auth()->user()->role ?? 'owner';
        $isOwner = $role === 'owner';
        $canStore = in_array($role, ['owner', 'store_admin']);
        $canCrm = in_array($role, ['owner', 'crm_marketer']);

        $roleLabel = match($role) {
            'owner' => 'Owner',
            'store_admin' => 'Store Admin',
            'crm_marketer' => 'CRM & Growth',
            default => ucfirst($role),
        };

        $pendingOrdersBadge = $canStore
            ? \App\Modules\Core\Models\Order::whereIn('status', ['paid', 'picking'])->count()
            : 0;

        $navGroups = array_values(array_filter([
            $isOwner ? [
                'title' => 'Overview',
                'items' => [
                    ['label' => 'Ringkasan', 'route' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                    ['label' => 'Keuangan & Margin', 'route' => route('admin.finance.index'), 'active' => request()->routeIs('admin.finance*'), 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ],
            ] : null,
            $canStore ? [
                'title' => 'Penjualan',
                'items' => [
                    ['label' => 'Pesanan', 'route' => route('admin.store.orders.index'), 'active' => request()->routeIs('admin.store.orders*'), 'badge' => $pendingOrdersBadge > 0 ? $pendingOrdersBadge : null, 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                    ['label' => 'Retur', 'route' => route('admin.store.returns.index'), 'active' => request()->routeIs('admin.store.returns*'), 'icon' => 'M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6'],
                    ['label' => 'Voucher', 'route' => route('admin.store.vouchers.index'), 'active' => request()->routeIs('admin.store.vouchers*'), 'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
                ],
            ] : null,
            $canStore ? [
                'title' => 'Katalog',
                'items' => [
                    ['label' => 'Produk & Stok', 'route' => route('admin.store.products.index'), 'active' => request()->routeIs('admin.store.products.index', 'admin.store.products.show', 'admin.store.products.edit'), 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                    ['label' => 'Tambah Produk', 'route' => route('admin.store.products.create'), 'active' => request()->routeIs('admin.store.products.create'), 'icon' => 'M12 4v16m8-8H4'],
                    ['label' => 'Ulasan Pembeli', 'route' => route('admin.store.reviews.index'), 'active' => request()->routeIs('admin.store.reviews*'), 'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
                ],
            ] : null,
            $canStore ? [
                'title' => 'Konten Toko',
                'items' => [
                    ['label' => 'Banner Hero', 'route' => route('admin.store.slides.index'), 'active' => request()->routeIs('admin.store.slides*'), 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                    ['label' => 'Try The Look', 'route' => route('admin.store.looks.index'), 'active' => request()->routeIs('admin.store.looks*'), 'icon' => 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z'],
                    ['label' => 'Koleksi & Seri', 'route' => route('admin.store.series.index'), 'active' => request()->routeIs('admin.store.series*'), 'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
                    ['label' => 'Drops & Waitlist', 'route' => route('admin.store.drops.index'), 'active' => request()->routeIs('admin.store.drops*'), 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                ],
            ] : null,
            $canCrm ? [
                'title' => 'CRM & Pelanggan',
                'items' => [
                    ['label' => 'Pelanggan', 'route' => route('admin.crm.customers.index'), 'active' => request()->routeIs('admin.crm.customers*'), 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['label' => 'Segmen RFM', 'route' => route('admin.crm.segments'), 'active' => request()->routeIs('admin.crm.segments*'), 'icon' => 'M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z'],
                    ['label' => 'Kampanye Email', 'route' => route('admin.crm.flows'), 'active' => request()->routeIs('admin.crm.flows*'), 'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                    ['label' => 'Poin Loyalitas', 'route' => route('admin.crm.loyalty'), 'active' => request()->routeIs('admin.crm.loyalty*'), 'icon' => 'M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7'],
                    ['label' => 'Afiliasi', 'route' => route('admin.crm.affiliates'), 'active' => request()->routeIs('admin.crm.affiliates*'), 'icon' => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1'],
                    ['label' => 'UU PDP', 'route' => route('admin.crm.dsr'), 'active' => request()->routeIs('admin.crm.dsr*'), 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                ],
            ] : null,
        ]));

        $activeGroupTitle = 'Workspace';
        $flatNav = [];
        foreach ($navGroups as $g) {
            foreach ($g['items'] as $it) {
                $flatNav[] = ['group' => $g['title'], 'label' => $it['label'], 'route' => $it['route']];
                if ($it['active']) {
                    $activeGroupTitle = $g['title'];
                }
            }
        }
    @endphp

    <div class="min-h-screen flex">
        <!-- Mobile Sidebar Backdrop -->
        <div id="admin-sidebar-backdrop" onclick="closeMobileSidebar()" class="hidden fixed inset-0 z-40 bg-black/70 backdrop-blur-xs lg:hidden"></div>

        <!-- MODERN FIXED SIDEBAR -->
        <aside id="admin-sidebar" class="fixed lg:sticky top-0 left-0 z-50 h-screen w-64 shrink-0 bg-[#0d0d10] border-r border-white/[0.07] flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
            <!-- Brand Header -->
            <div class="h-14 px-5 border-b border-white/[0.07] flex items-center justify-between shrink-0">
                <a href="{{ $isOwner ? route('admin.dashboard') : route('admin.store.orders.index') }}" class="flex items-center gap-2.5 min-w-0">
                    <span class="size-7 rounded-md bg-gradient-to-br from-[#BA805E] to-[#8A4F35] text-white font-serif text-sm font-semibold grid place-items-center shrink-0">M</span>
                    <div class="leading-none min-w-0">
                        <span class="font-serif text-base tracking-[0.18em] text-white block">MOZÉRA</span>
                        <span class="text-[9px] uppercase tracking-[0.22em] text-neutral-500 font-semibold">Workspace</span>
                    </div>
                </a>
                <button type="button" onclick="closeMobileSidebar()" aria-label="Tutup menu" class="lg:hidden p-1.5 text-neutral-400 hover:text-white cursor-pointer">
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Quick Search Trigger -->
            <div class="px-3 pt-3 pb-2 shrink-0">
                <button type="button" onclick="openQuickJump()" class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg bg-white/[0.03] hover:bg-white/[0.06] border border-white/[0.07] text-xs text-neutral-400 hover:text-neutral-200 transition-colors cursor-pointer">
                    <span class="flex items-center gap-2">
                        <svg class="size-3.5 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>Cari menu...</span>
                    </span>
                    <kbd class="text-[10px] font-mono text-neutral-500 bg-white/[0.05] px-1.5 py-0.5 rounded">Ctrl K</kbd>
                </button>
            </div>

            <!-- Scrollable Grouped Navigation -->
            <nav aria-label="Navigasi Admin" class="flex-1 overflow-y-auto px-3 py-2 space-y-5 custom-scrollbar">
                @foreach($navGroups as $group)
                    <div class="space-y-1">
                        <p class="px-2.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-neutral-500">
                            {{ $group['title'] }}
                        </p>
                        <ul class="space-y-0.5">
                            @foreach($group['items'] as $item)
                                <li>
                                    <a href="{{ $item['route'] }}"
                                        class="group relative flex items-center justify-between gap-2.5 px-2.5 py-2 rounded-lg text-[13px] transition-colors {{ $item['active'] ? 'bg-white/[0.08] text-white font-medium' : 'text-neutral-400 hover:text-neutral-100 hover:bg-white/[0.04]' }}">
                                        @if($item['active'])
                                            <span class="absolute left-0 top-1.5 bottom-1.5 w-[2.5px] rounded-r bg-[#BA805E]"></span>
                                        @endif
                                        <span class="flex items-center gap-2.5 min-w-0">
                                            <svg class="size-4 shrink-0 {{ $item['active'] ? 'text-[#DCC3AD]' : 'text-neutral-500 group-hover:text-neutral-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="{{ $item['icon'] }}"/>
                                            </svg>
                                            <span class="truncate">{{ $item['label'] }}</span>
                                        </span>
                                        @if(!empty($item['badge']))
                                            <span class="shrink-0 min-w-[20px] px-1.5 py-0.5 rounded-md bg-[#BA805E]/20 text-[#E8CCB3] text-[10px] font-semibold tabular-nums text-center">
                                                {{ $item['badge'] }}
                                            </span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            <!-- Sidebar Footer: User Profile & Logout -->
            <div class="p-3 border-t border-white/[0.07] shrink-0">
                <div class="flex items-center justify-between gap-2 p-2 rounded-lg bg-white/[0.03] border border-white/[0.05]">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="size-8 rounded-md bg-[#BA805E]/20 text-[#E8CCB3] border border-[#BA805E]/30 flex items-center justify-center font-semibold text-xs shrink-0">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name ?? 'Staf' }}</p>
                            <p class="text-[10px] text-neutral-400 truncate">{{ $roleLabel }}</p>
                        </div>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" title="Keluar" class="p-1.5 rounded-md text-neutral-400 hover:text-rose-400 hover:bg-white/[0.06] transition-colors cursor-pointer">
                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- MAIN WORKSPACE COLUMN -->
        <div class="flex-1 min-w-0 flex flex-col">
            <!-- Sticky Glass Top Bar -->
            <header class="sticky top-0 z-30 h-14 bg-[#09090b]/85 backdrop-blur-md border-b border-white/[0.07] px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" onclick="openMobileSidebar()" aria-label="Buka menu navigasi" class="lg:hidden p-1.5 -ml-1.5 rounded-lg text-neutral-400 hover:text-white hover:bg-white/[0.06] cursor-pointer">
                        <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    <!-- Clean Breadcrumb -->
                    <div class="flex items-center gap-2 text-xs min-w-0">
                        <span class="hidden sm:inline text-neutral-500">{{ $activeGroupTitle }}</span>
                        <span class="hidden sm:inline text-neutral-700">/</span>
                        <h1 class="font-semibold text-white truncate">@yield('page_title', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    @if(app()->environment('local') && config('app.demo_login', false))
                        <div class="hidden xl:flex items-center gap-1 bg-white/[0.03] border border-white/[0.07] px-1.5 py-1 rounded-lg">
                            @php $allUsers = \App\Models\User::where('is_active', true)->whereIn('role', ['owner', 'store_admin', 'crm_marketer'])->get(); @endphp
                            @foreach($allUsers as $u)
                                <form action="{{ route('admin.quick-login', $u->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-[10px] px-2 py-0.5 rounded transition-colors cursor-pointer {{ auth()->id() === $u->id ? 'bg-[#BA805E] text-white font-semibold' : 'text-neutral-400 hover:text-white' }}" title="{{ $u->name }}">
                                        {{ ucfirst(explode('_', $u->role)[0]) }}
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    @endif

                    @yield('page_actions')

                    <a href="{{ route('shop.home') }}" target="_blank" class="px-3 py-1.5 rounded-lg border border-white/[0.1] bg-white/[0.04] hover:bg-white/[0.08] text-neutral-200 hover:text-white text-xs font-medium flex items-center gap-1.5 transition-colors">
                        <span class="hidden sm:inline">Lihat Toko</span>
                        <svg class="size-3.5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </header>

            <!-- Content Canvas -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <div class="max-w-[1360px] mx-auto space-y-6">
                    <!-- Subtle Subtitle Header -->
                    @hasSection('page_subtitle')
                        <div class="-mb-2">
                            <p class="text-xs text-neutral-400">@yield('page_subtitle')</p>
                        </div>
                    @endif

                    <!-- Flash Notifications -->
                    @if(session('success'))
                        <div class="p-3.5 rounded-lg border-l-2 border-emerald-500 bg-emerald-950/35 border border-emerald-500/20 text-emerald-200 text-xs sm:text-sm flex items-center gap-3">
                            <svg class="size-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="p-3.5 rounded-lg border-l-2 border-rose-500 bg-rose-950/35 border border-rose-500/20 text-rose-200 text-xs sm:text-sm flex items-center gap-3">
                            <svg class="size-4 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif
                    @if(session('info'))
                        <div class="p-3.5 rounded-lg border-l-2 border-sky-500 bg-sky-950/35 border border-sky-500/20 text-sky-200 text-xs sm:text-sm flex items-center gap-3">
                            <svg class="size-4 text-sky-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ session('info') }}</span>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- QUICK JUMP COMMAND PALETTE (Ctrl+K) -->
    <div id="admin-quick-jump" class="hidden fixed inset-0 z-50 bg-black/75 backdrop-blur-sm flex items-start justify-center pt-[14vh] p-4" onclick="if(event.target===this) closeQuickJump()">
        <div class="w-full max-w-lg rounded-xl border border-white/[0.1] bg-[#121216] shadow-2xl overflow-hidden">
            <div class="flex items-center gap-3 px-4 py-3 border-b border-white/[0.08]">
                <svg class="size-4 text-neutral-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" id="quick-jump-input" oninput="filterQuickJump(this.value)" placeholder="Ketik nama menu (mis. Pesanan, Produk, Margin, Banner)..." class="w-full bg-transparent text-sm text-white placeholder:text-neutral-500 focus:outline-none">
                <kbd class="text-[10px] font-mono text-neutral-500 border border-white/[0.1] px-1.5 py-0.5 rounded">ESC</kbd>
            </div>
            <ul id="quick-jump-list" class="max-h-72 overflow-y-auto divide-y divide-white/[0.04] p-1.5">
                @foreach($flatNav as $item)
                    <li data-qj-item="{{ strtolower($item['group'] . ' ' . $item['label']) }}">
                        <a href="{{ $item['route'] }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-white/[0.06] text-xs transition-colors">
                            <span class="font-medium text-neutral-100">{{ $item['label'] }}</span>
                            <span class="text-[10px] uppercase tracking-wider text-neutral-500">{{ $item['group'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <script>
        function openMobileSidebar() {
            document.getElementById('admin-sidebar')?.classList.remove('-translate-x-full');
            document.getElementById('admin-sidebar-backdrop')?.classList.remove('hidden');
        }
        function closeMobileSidebar() {
            document.getElementById('admin-sidebar')?.classList.add('-translate-x-full');
            document.getElementById('admin-sidebar-backdrop')?.classList.add('hidden');
        }
        function openQuickJump() {
            const modal = document.getElementById('admin-quick-jump');
            const input = document.getElementById('quick-jump-input');
            if (!modal) return;
            modal.classList.remove('hidden');
            if (input) {
                input.value = '';
                filterQuickJump('');
                setTimeout(() => input.focus(), 20);
            }
        }
        function closeQuickJump() {
            document.getElementById('admin-quick-jump')?.classList.add('hidden');
        }
        function filterQuickJump(q) {
            const needle = (q || '').trim().toLowerCase();
            document.querySelectorAll('[data-qj-item]').forEach(li => {
                const hay = li.getAttribute('data-qj-item') || '';
                li.classList.toggle('hidden', needle !== '' && !hay.includes(needle));
            });
        }
        document.addEventListener('keydown', e => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                openQuickJump();
            } else if (e.key === 'Escape') {
                closeQuickJump();
                closeMobileSidebar();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
