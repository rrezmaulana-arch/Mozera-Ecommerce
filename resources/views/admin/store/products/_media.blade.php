{{-- Foto produk: unggah file (utama + galeri) atau isi URL manual. $product opsional (mode edit). --}}
@php $product = $product ?? null; @endphp
<div class="space-y-4">
    <div class="flex items-center justify-between border-b border-neutral-800 pb-2">
        <h3 class="text-xs font-bold uppercase tracking-wider text-[#BA805E]">Foto Produk</h3>
        <span class="text-[10px] text-neutral-500">JPG, PNG, WEBP · maks 5 MB per foto</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-[180px_1fr] gap-5">
        {{-- Foto utama --}}
        <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-neutral-400 mb-1.5">Foto utama</label>
            <label for="primary_image_file" class="group relative flex aspect-[4/5] cursor-pointer items-center justify-center overflow-hidden rounded-2xl border border-dashed border-neutral-700 bg-neutral-950 hover:border-[#BA805E] transition-colors">
                <img id="primary-preview" src="{{ $product?->primary_image }}" alt="" class="{{ $product?->primary_image ? '' : 'hidden' }} h-full w-full object-contain p-2">
                <span id="primary-placeholder" class="{{ $product?->primary_image ? 'hidden' : '' }} px-4 text-center text-[11px] text-neutral-500">
                    <svg class="mx-auto mb-2 size-6 text-neutral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Klik untuk unggah foto
                </span>
                <span class="absolute inset-x-2 bottom-2 rounded-lg bg-black/70 py-1 text-center text-[10px] font-semibold text-white opacity-0 group-hover:opacity-100 transition-opacity">Ganti foto</span>
            </label>
            <input type="file" id="primary_image_file" name="primary_image_file" accept="image/jpeg,image/png,image/webp,image/avif" class="sr-only" data-preview="primary-preview" data-placeholder="primary-placeholder">
            @error('primary_image_file')<p class="mt-1 text-[11px] text-rose-400">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-4">
            {{-- Galeri --}}
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-neutral-400 mb-1.5">Galeri (tampak samping, belakang, detail kain)</label>
                @if($product && ! empty($product->gallery_images))
                    <div class="mb-3 flex flex-wrap gap-2">
                        @foreach($product->gallery_images as $img)
                            <label class="group relative block size-20 cursor-pointer overflow-hidden rounded-xl border border-neutral-700 bg-neutral-950">
                                <img src="{{ $img }}" alt="" class="h-full w-full object-contain p-1">
                                <input type="checkbox" name="remove_gallery[]" value="{{ $img }}" class="peer sr-only">
                                <span class="absolute inset-0 hidden items-center justify-center bg-rose-950/80 text-[10px] font-bold text-rose-200 peer-checked:flex">Dihapus</span>
                                <span class="absolute right-1 top-1 grid size-5 place-items-center rounded-full bg-black/70 text-[11px] text-white peer-checked:hidden" title="Klik untuk hapus">&times;</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="mb-2 text-[10px] text-neutral-500">Klik foto untuk menandai hapus, lalu simpan.</p>
                @endif
                <input type="file" name="gallery_files[]" multiple accept="image/jpeg,image/png,image/webp,image/avif" data-gallery-preview="gallery-new-preview"
                    class="block w-full text-[11px] text-neutral-400 file:mr-3 file:rounded-full file:border-0 file:bg-neutral-800 file:px-4 file:py-2 file:text-[11px] file:font-semibold file:text-white hover:file:bg-neutral-700">
                <div id="gallery-new-preview" class="mt-2 flex flex-wrap gap-2"></div>
                @error('gallery_files')<p class="mt-1 text-[11px] text-rose-400">{{ $message }}</p>@enderror
                @error('gallery_files.*')<p class="mt-1 text-[11px] text-rose-400">{{ $message }}</p>@enderror
            </div>

            <details class="rounded-xl border border-neutral-800 bg-neutral-950/60 p-3" @if($errors->has('primary_image')) open @endif>
                <summary class="cursor-pointer text-[11px] font-semibold text-neutral-400">Atau pakai URL / path foto yang sudah ada</summary>
                <input type="text" name="primary_image" value="{{ old('primary_image', $product?->primary_image) }}" placeholder="https://... atau /images/models/nama-foto.webp"
                    class="mt-2 w-full px-3.5 py-2.5 bg-neutral-950 border border-neutral-700 rounded-xl text-white focus:outline-none focus:border-[#BA805E]">
                <p class="mt-1 text-[10px] text-neutral-500">Diabaikan bila Anda mengunggah file foto utama.</p>
                @error('primary_image')<p class="mt-1 text-[11px] text-rose-400">{{ $message }}</p>@enderror
            </details>

            <label class="flex items-start gap-3 rounded-xl border border-neutral-800 bg-neutral-950/60 p-3 cursor-pointer">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product?->is_featured)) class="mt-0.5 rounded border-neutral-700 text-[#BA805E] focus:ring-0">
                <span>
                    <span class="block text-xs font-semibold text-neutral-200">Tampilkan di beranda (Produk Pilihan)</span>
                    <span class="block text-[10px] text-neutral-500">Produk pilihan tampil paling depan di bagian “New Arrivals” beranda.</span>
                </span>
            </label>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
document.addEventListener('change', function (e) {
    const input = e.target;
    if (input.matches('input[type=file][data-preview]') && input.files[0]) {
        const img = document.getElementById(input.dataset.preview);
        img.src = URL.createObjectURL(input.files[0]);
        img.classList.remove('hidden');
        document.getElementById(input.dataset.placeholder)?.classList.add('hidden');
    }
    if (input.matches('input[type=file][data-gallery-preview]')) {
        const box = document.getElementById(input.dataset.galleryPreview);
        box.innerHTML = '';
        [...input.files].forEach(f => {
            const el = document.createElement('img');
            el.src = URL.createObjectURL(f);
            el.className = 'size-16 rounded-lg border border-neutral-700 bg-neutral-950 object-contain p-1';
            box.appendChild(el);
        });
    }
});
</script>
@endpush
@endonce
