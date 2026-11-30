@extends('layouts.admin')

@section('title', 'Manajemen Pesanan — ITSFRIDAY Admin')
@section('page_title', 'Pesanan')
@section('page_subtitle', 'Cari nomor pesanan dan pantau pembayaran atau pengiriman')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <nav aria-label="Antrean pesanan" class="flex flex-wrap gap-2">
            @foreach(['' => 'Semua pesanan', 'to_prepare' => 'Perlu disiapkan', 'packed' => 'Siap dikirim', 'shipped' => 'Dalam pengiriman'] as $status => $label)
                <a href="{{ route('admin.store.orders.index', array_filter(['status' => $status])) }}"
                    class="rounded-md border px-4 py-2 text-sm {{ request('status', '') === $status ? 'border-stone-300 bg-stone-100 text-neutral-900' : 'border-neutral-700 text-neutral-300' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="flex items-center gap-2">
            <!-- Odoo List / Kanban View Switcher -->
            <div class="inline-flex rounded-xl border border-neutral-700 bg-neutral-900 p-0.5 text-xs">
                <a href="{{ route('admin.store.orders.index', array_merge(request()->except('view', 'page'), ['view' => 'list'])) }}"
                    class="px-3 py-1.5 rounded-lg font-semibold transition-colors {{ ($viewMode ?? 'list') === 'list' ? 'bg-neutral-700 text-white' : 'text-neutral-400 hover:text-white' }}">
                    List
                </a>
                <a href="{{ route('admin.store.orders.index', array_merge(request()->except('view', 'page'), ['view' => 'kanban'])) }}"
                    class="px-3 py-1.5 rounded-lg font-semibold transition-colors {{ ($viewMode ?? 'list') === 'kanban' ? 'bg-[#BA805E] text-white' : 'text-neutral-400 hover:text-white' }}">
                    Kanban
                </a>
            </div>
            <a href="{{ route('admin.store.orders.export', request()->only(['status', 'channel_id', 'search'])) }}"
                class="inline-flex items-center gap-2 rounded-xl border border-neutral-700 bg-neutral-900 hover:bg-neutral-800 px-4 py-2 text-xs font-semibold text-neutral-200 transition-colors">
                <svg class="size-4 text-[#DCC3AD]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Ekspor CSV
            </a>
        </div>
    </div>
    <!-- Filters -->
    <div class="bg-neutral-900 border border-neutral-800 rounded-3xl p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.store.orders.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor order / pelanggan..." class="w-full px-3 py-2 bg-neutral-950 border border-neutral-700 rounded-xl text-white focus:outline-none">
            </div>
            <div>
                <select name="channel_id" onchange="this.form.submit()" class="w-full px-3 py-2 bg-neutral-950 border border-neutral-700 rounded-xl text-white focus:outline-none">
                    <option value="">Semua Kanal</option>
                    @foreach($channels as $c)
                        <option value="{{ $c->id }}" {{ request('channel_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="status" onchange="this.form.submit()" class="w-full px-3 py-2 bg-neutral-950 border border-neutral-700 rounded-xl text-white focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="to_prepare" @selected(request('status') === 'to_prepare')>Perlu disiapkan</option>
                    @foreach(\App\Modules\Core\Models\Order::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="w-full py-2 bg-neutral-800 hover:bg-neutral-700 rounded-xl font-semibold text-white">Filter</button>
            </div>
        </form>
    </div>

    <!-- Orders View (Kanban or List) -->
    @if(($viewMode ?? 'list') === 'kanban')
        <div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-5 gap-4 items-start">
            @foreach($kanbanColumns as $colKey => $col)
                <div class="rounded-2xl border border-neutral-800 bg-[#111114] p-3 space-y-3">
                    <div class="flex items-center justify-between px-1 pb-2 border-b border-neutral-800">
                        <h3 class="text-[11px] font-bold uppercase tracking-wider text-neutral-300">{{ $col['label'] }}</h3>
                        <span class="font-mono text-[10px] font-bold px-2 py-0.5 rounded bg-neutral-800 text-neutral-300">{{ $col['items']->count() }}</span>
                    </div>
                    <div class="space-y-2.5 max-h-[65vh] overflow-y-auto custom-scrollbar pr-0.5">
                        @forelse($col['items'] as $ord)
                            <a href="{{ route('admin.store.orders.show', $ord->id) }}" class="block rounded-xl border border-neutral-800 bg-[#17171c] hover:border-[#BA805E] p-3.5 space-y-2 transition-colors">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono text-[11px] font-bold text-white">{{ $ord->order_number }}</span>
                                    <span class="text-[10px] text-neutral-500">{{ $ord->created_at->format('d M') }}</span>
                                </div>
                                <p class="text-xs font-semibold text-neutral-200 truncate">{{ $ord->customer_name }}</p>
                                <p class="text-[10px] text-neutral-400 truncate">{{ $ord->items->sum('quantity') }} pcs · {{ $ord->channel?->name }}</p>
                                <div class="pt-1.5 border-t border-neutral-800/80 flex items-center justify-between">
                                    <span class="font-mono text-xs font-bold text-[#DCC3AD]">{{ \App\Modules\Shared\Money\Money::format($ord->grand_total_idr) }}</span>
                                    <x-admin.status-pill type="order" :status="$ord->status" />
                                </div>
                            </a>
                        @empty
                            <p class="py-6 text-center text-[11px] text-neutral-600">Kosong</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    @else
    <div class="bg-neutral-900 border border-neutral-800 rounded-3xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-neutral-300">
                <thead class="text-[10px] uppercase tracking-wider text-neutral-500 border-b border-neutral-800 bg-neutral-950/40">
                    <tr>
                        <th class="py-3.5 px-4">Nomor Pesanan</th>
                        <th class="py-3.5 px-4">Kanal</th>
                        <th class="py-3.5 px-4">Pelanggan</th>
                        <th class="py-3.5 px-4">Item & Varian</th>
                        <th class="py-3.5 px-4">Total Rupiah</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Waktu</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-800/60 font-normal">
                    @forelse($orders as $ord)
                        <tr class="hover:bg-neutral-800/40 transition-colors">
                            <td class="py-3.5 px-4 font-mono font-bold text-white">{{ $ord->order_number }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-neutral-800 text-neutral-300 border border-neutral-700">
                                    {{ $ord->channel->name }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-bold text-white">{{ $ord->customer_name }}</p>
                                <p class="text-[10px] text-neutral-500">{{ $ord->shipping_city }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-neutral-400">
                                {{ $ord->items->sum('quantity') }} pcs ({{ $ord->items->pluck('product_name')->unique()->join(', ') }})
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-white">
                                {{ \App\Modules\Shared\Money\Money::format($ord->grand_total_idr) }}
                            </td>
                            <td class="py-3.5 px-4">
                                <x-admin.status-pill type="order" :status="$ord->status" />
                            </td>
                            <td class="py-3.5 px-4 text-neutral-500 text-[11px]">{{ $ord->created_at->format('d M H:i') }}</td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('admin.store.orders.show', $ord->id) }}" class="text-brand-300 hover:underline font-semibold">Buka</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-8 text-center text-sm text-neutral-400">Belum ada pesanan yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-neutral-800">
            {{ $orders->links() }}
        </div>
    </div>
    @endif
</div>
@endsection

