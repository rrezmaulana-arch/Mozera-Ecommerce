@extends('layouts.admin')

@section('title', 'Ulasan Pembeli — MOZÉRA Admin')
@section('page_title', 'Ulasan Pembeli & Proporsi Fit')
@section('page_subtitle', 'Moderasi ulasan produk, tinggi badan pemakai, dan status verifikasi')

@section('content')
<div class="bg-neutral-900 border border-neutral-800 rounded-3xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-neutral-300">
            <thead class="text-[10px] uppercase tracking-wider text-neutral-500 border-b border-neutral-800 bg-neutral-950/40">
                <tr>
                    <th class="py-3.5 px-4">Pembeli</th>
                    <th class="py-3.5 px-4">Produk</th>
                    <th class="py-3.5 px-4">Rating &amp; Postur</th>
                    <th class="py-3.5 px-4">Komentar</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-800/60">
                @forelse($reviews as $rev)
                    <tr class="hover:bg-neutral-800/40 transition-colors {{ $rev->is_approved ? '' : 'opacity-60' }}">
                        <td class="py-3.5 px-4">
                            <p class="font-bold text-white">{{ $rev->customer_name }}</p>
                            <p class="text-[10px] text-neutral-500">{{ $rev->customer_email }}</p>
                            @if($rev->is_verified)
                                <span class="text-[10px] text-emerald-400 font-semibold">Terverifikasi</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-semibold text-neutral-200">{{ $rev->product?->name ?? '-' }}</span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <p class="text-[#DCC3AD]">{{ str_repeat('★', $rev->rating) }}</p>
                            <p class="text-[10px] text-neutral-400">
                                {{ $rev->reviewer_height_cm ? $rev->reviewer_height_cm . ' cm' : '-' }}
                                @if($rev->size_worn) · {{ $rev->size_worn }} @endif
                            </p>
                        </td>
                        <td class="py-3.5 px-4 max-w-sm text-neutral-300">{{ $rev->comment }}</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <x-admin.status-pill :tone="$rev->is_approved ? 'success' : 'neutral'" :label="$rev->is_approved ? 'Tampil' : 'Disembunyikan'" />
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-2">
                            <form action="{{ route('admin.store.reviews.toggle', $rev->id) }}" method="POST" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="rounded-lg border border-neutral-700 px-2.5 py-1 text-[11px] font-semibold text-neutral-300 hover:bg-neutral-800">
                                    {{ $rev->is_approved ? 'Sembunyikan' : 'Tampilkan' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.store.reviews.destroy', $rev->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus ulasan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-900/60 px-2.5 py-1 text-[11px] font-semibold text-rose-300 hover:bg-rose-950/50">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-neutral-500">Belum ada ulasan pembeli.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-neutral-800">
        {{ $reviews->links() }}
    </div>
</div>
@endsection
