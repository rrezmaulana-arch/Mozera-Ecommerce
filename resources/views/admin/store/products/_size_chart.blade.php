{{-- Tabel ukuran per produk (opsional). Dipakai Panduan Ukuran di halaman produk. --}}
@php
    $product = $product ?? null;
    $rows = old('size_chart', $product?->size_chart ?? []);
    $rows = array_values(array_pad($rows, max(4, count($rows) + 1), []));
@endphp
<div class="space-y-3">
    <div class="flex items-center justify-between border-b border-neutral-800 pb-2">
        <h3 class="text-xs font-bold uppercase tracking-wider text-[#BA805E]">Tabel Ukuran (Panduan Ukuran)</h3>
        <span class="text-[10px] text-neutral-500">Ukuran busana dalam cm · kosongkan baris yang tidak dipakai</span>
    </div>
    <div class="overflow-x-auto rounded-2xl border border-neutral-800">
        <table class="w-full text-left text-xs">
            <thead class="bg-neutral-950/60 text-[10px] uppercase tracking-wider text-neutral-500">
                <tr>
                    <th class="px-3 py-2.5">Ukuran</th>
                    <th class="px-3 py-2.5">Lingkar dada</th>
                    <th class="px-3 py-2.5">Panjang baju</th>
                    <th class="px-3 py-2.5">Panjang lengan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-800">
                @foreach($rows as $i => $row)
                    <tr>
                        <td class="px-2 py-1.5"><input type="text" name="size_chart[{{ $i }}][size]" value="{{ $row['size'] ?? '' }}" placeholder="{{ ['All Size', 'S', 'M', 'L'][$i] ?? 'XL' }}" class="w-full min-w-20 px-2.5 py-1.5 bg-neutral-950 border border-neutral-700 rounded-lg text-white focus:border-[#BA805E] focus:outline-none"></td>
                        <td class="px-2 py-1.5"><input type="number" name="size_chart[{{ $i }}][chest]" value="{{ $row['chest'] ?? '' }}" placeholder="110" class="w-full min-w-20 px-2.5 py-1.5 bg-neutral-950 border border-neutral-700 rounded-lg text-white focus:border-[#BA805E] focus:outline-none"></td>
                        <td class="px-2 py-1.5"><input type="number" name="size_chart[{{ $i }}][length]" value="{{ $row['length'] ?? '' }}" placeholder="115" class="w-full min-w-20 px-2.5 py-1.5 bg-neutral-950 border border-neutral-700 rounded-lg text-white focus:border-[#BA805E] focus:outline-none"></td>
                        <td class="px-2 py-1.5"><input type="number" name="size_chart[{{ $i }}][sleeve]" value="{{ $row['sleeve'] ?? '' }}" placeholder="55" class="w-full min-w-20 px-2.5 py-1.5 bg-neutral-950 border border-neutral-700 rounded-lg text-white focus:border-[#BA805E] focus:outline-none"></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @error('size_chart.*')<p class="text-[11px] text-rose-400">{{ $message }}</p>@enderror
    <p class="text-[10px] text-neutral-500">Isi “Panjang Baju (cm)” di atas agar kalkulator jatuh panjang di toko bekerja. Lingkar dada dipakai untuk rekomendasi ukuran otomatis.</p>
</div>
