@extends('layouts.admin')

@php $editing = $look->exists; @endphp
@section('title', ($editing ? 'Edit Look' : 'Tambah Look') . ' — MOZÉRA Admin')
@section('page_title', $editing ? 'Edit Look: ' . $look->title : 'Tambah Look Baru')
@section('page_subtitle', 'Konten runway “Try The Look” di beranda toko')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <a href="{{ route('admin.store.looks.index') }}" class="inline-flex items-center gap-1.5 text-xs text-neutral-400 hover:text-white">
        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke daftar look
    </a>

    <form method="POST" action="{{ $editing ? route('admin.store.looks.update', $look->id) : route('admin.store.looks.store') }}" enctype="multipart/form-data"
        class="space-y-6 rounded-3xl border border-neutral-800 bg-neutral-900 p-6 text-xs sm:p-8">
        @csrf
        @if($editing) @method('PUT') @endif

        @if($errors->any())
            <div class="rounded-2xl border border-rose-500/40 bg-rose-950/40 p-4 text-rose-300">
                <ul class="list-disc pl-5">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Judul look *</label>
                <input type="text" name="title" value="{{ old('title', $look->title) }}" required placeholder="PUSPA Sage Green Kimono" class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-white focus:border-[#BA805E] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Keterangan singkat</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $look->subtitle) }}" placeholder="Kosongkan untuk otomatis: material · harga" class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-white focus:border-[#BA805E] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Produk yang ditautkan *</label>
                <select name="product_id" id="look-product" required class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-white focus:border-[#BA805E] focus:outline-none">
                    <option value="">Pilih produk</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" @selected(old('product_id', $look->product_id) == $p->id)
                            data-skus='@json($p->skus->map(fn ($s) => ['code' => $s->sku_code, 'name' => $s->name])->values())'>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">Varian yang dibuka (opsional)</label>
                <select name="variant_sku" id="look-variant" data-current="{{ old('variant_sku', $look->variant_sku) }}" class="w-full rounded-xl border border-neutral-700 bg-neutral-950 px-3.5 py-2.5 text-white focus:border-[#BA805E] focus:outline-none">
                    <option value="">Varian default</option>
                </select>
            </div>
        </div>

        <div class="space-y-3 border-t border-neutral-800 pt-5">
            <div class="flex items-center justify-between">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#BA805E]">Foto model 3 sudut</h3>
                <span class="text-[10px] text-neutral-500">Disarankan PNG/WEBP transparan, tinggi ±1400px</span>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                @foreach(['front_image' => 'Tampak depan *', 'side_image' => 'Tampak samping', 'back_image' => 'Tampak belakang'] as $field => $label)
                    <div>
                        <label class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-neutral-400">{{ $label }}</label>
                        <label for="{{ $field }}_file" class="group relative flex aspect-[3/4] cursor-pointer items-end justify-center overflow-hidden rounded-2xl border border-dashed border-neutral-700 bg-gradient-to-b from-[#F3ECE2] to-[#FAF7F2] hover:border-[#BA805E]">
                            <img id="{{ $field }}-preview" src="{{ $look->{$field} }}" alt="" class="{{ $look->{$field} ? '' : 'hidden' }} h-full w-auto object-contain">
                            <span id="{{ $field }}-placeholder" class="{{ $look->{$field} ? 'hidden' : '' }} absolute inset-0 grid place-items-center text-[11px] text-neutral-500">Klik untuk unggah</span>
                            <span class="absolute inset-x-2 bottom-2 rounded-lg bg-black/70 py-1 text-center text-[10px] font-semibold text-white opacity-0 transition-opacity group-hover:opacity-100">Ganti foto</span>
                        </label>
                        <input type="file" id="{{ $field }}_file" name="{{ $field }}_file" accept="image/png,image/webp,image/jpeg,image/avif" class="sr-only" data-preview="{{ $field }}-preview" data-placeholder="{{ $field }}-placeholder">
                        <input type="text" name="{{ $field }}" value="{{ old($field) }}" placeholder="atau path: /images/models/..." class="mt-2 w-full rounded-lg border border-neutral-800 bg-neutral-950 px-2.5 py-1.5 text-[11px] text-neutral-300 focus:border-[#BA805E] focus:outline-none">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-6 border-t border-neutral-800 pt-5">
            <div class="flex items-center gap-2">
                <label class="text-[10px] font-bold uppercase tracking-wider text-neutral-400">Urutan</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $look->sort_order) }}" min="0" class="w-24 rounded-lg border border-neutral-700 bg-neutral-950 px-2.5 py-1.5 text-center text-white">
            </div>
            <label class="flex cursor-pointer items-center gap-2 text-neutral-300">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $look->is_active)) class="rounded border-neutral-700 text-[#BA805E] focus:ring-0">
                Tampilkan di beranda
            </label>
        </div>

        <div class="flex justify-end gap-3 border-t border-neutral-800 pt-5">
            <a href="{{ route('admin.store.looks.index') }}" class="rounded-xl border border-neutral-700 px-5 py-2.5 font-bold text-neutral-300 hover:bg-neutral-800">Batal</a>
            <button type="submit" class="rounded-xl bg-[#BA805E] px-6 py-2.5 font-bold text-white hover:bg-[#A66747]">{{ $editing ? 'Simpan Perubahan' : 'Tambah ke Beranda' }}</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const product = document.getElementById('look-product');
    const variant = document.getElementById('look-variant');
    function fillVariants() {
        const opt = product.selectedOptions[0];
        const skus = opt && opt.dataset.skus ? JSON.parse(opt.dataset.skus) : [];
        const current = variant.dataset.current;
        variant.innerHTML = '<option value="">Varian default</option>' + skus.map(s =>
            `<option value="${s.code}" ${s.code === current ? 'selected' : ''}>${s.name} (${s.code})</option>`).join('');
    }
    product.addEventListener('change', () => { variant.dataset.current = ''; fillVariants(); });
    fillVariants();

    document.addEventListener('change', e => {
        const input = e.target;
        if (input.matches('input[type=file][data-preview]') && input.files[0]) {
            const img = document.getElementById(input.dataset.preview);
            img.src = URL.createObjectURL(input.files[0]);
            img.classList.remove('hidden');
            document.getElementById(input.dataset.placeholder)?.classList.add('hidden');
        }
    });
})();
</script>
@endpush
