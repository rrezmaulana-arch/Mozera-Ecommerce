<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Models\Product;
use App\Modules\Core\Models\Series;
use App\Modules\Core\Models\Sku;
use App\Modules\Shared\Audit\AuditLogger;
use App\Modules\Shared\Media\ImageUploader;
use App\Modules\Wms\Models\Location;
use App\Modules\Wms\Models\StockBalance;
use App\Modules\Wms\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    private const MAX_GALLERY = 8;

    public function index(Request $request)
    {
        $query = Product::with(['series', 'skus']);

        if ($request->filled('series_id')) {
            $query->where('series_id', $request->series_id);
        }

        if ($request->filled('search')) {
            $search = '%' . $request->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                  ->orWhere('description', 'like', $search);
            });
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $allSeries = Series::where('is_active', true)->get();

        return view('admin.store.products.index', compact('products', 'allSeries'));
    }

    public function create()
    {
        $allSeries = Series::where('is_active', true)->get();
        return view('admin.store.products.create', compact('allSeries'));
    }

    public function store(Request $request)
    {
        $request->validate(array_merge($this->productRules(), [
            'skus' => 'required|array|min:1|max:50',
            'skus.*.sku_code' => 'required|string|distinct|max:50|unique:skus,sku_code',
            'skus.*.name' => 'required|string|max:150',
            'skus.*.color' => 'nullable|string|max:50',
            'skus.*.size' => 'nullable|string|max:50',
            'skus.*.price_idr' => 'required|integer|between:0,100000000',
            'skus.*.cost_idr' => 'nullable|integer|between:0,100000000',
            'skus.*.barcode' => 'nullable|string|max:50',
        ]), $this->messages());

        $primary = $request->hasFile('primary_image_file')
            ? ImageUploader::store($request->file('primary_image_file'), 'products')
            : ($request->primary_image ?: '/images/models/outer-a-1.webp');

        $gallery = [];
        foreach ((array) $request->file('gallery_files', []) as $file) {
            $gallery[] = ImageUploader::store($file, 'products');
        }

        $product = Product::create([
            'ulid' => (string) Str::ulid(),
            'name' => $request->name,
            'series_id' => $request->series_id,
            'category' => $request->category,
            'material' => $request->material,
            'length_cm' => $request->length_cm,
            'size_chart' => $this->sizeChartFrom($request),
            'care_instructions' => $request->care_instructions,
            'description' => $request->description,
            'primary_image' => $primary,
            'gallery_images' => array_slice($gallery, 0, self::MAX_GALLERY),
            'is_preorder' => (bool) $request->is_preorder,
            'preorder_lead_days' => $request->preorder_lead_days ?: 0,
            'is_active' => true,
            'is_featured' => (bool) $request->is_featured,
        ]);

        foreach ($request->skus as $skuData) {
            Sku::create([
                'ulid' => (string) Str::ulid(),
                'product_id' => $product->id,
                'sku_code' => strtoupper($skuData['sku_code']),
                'name' => $skuData['name'],
                'color' => $skuData['color'] ?? null,
                'size' => $skuData['size'] ?? 'All Size',
                'price_idr' => $skuData['price_idr'],
                'cost_idr' => $skuData['cost_idr'] ?? 0,
                'barcode' => $skuData['barcode'] ?? null,
                'image_url' => $product->primary_image,
                'is_active' => true,
            ]);
        }

        return redirect()->route('admin.store.products.show', $product->id)->with('success', "Produk '{$product->name}' berhasil ditambahkan beserta varian SKU!");
    }

    public function show(int $id)
    {
        $product = Product::with(['series', 'skus'])->withCount('reviews')->findOrFail($id);
        $stockBalances = StockBalance::forStore()->whereIn('sku_id', $product->skus->pluck('id'))->get()->keyBy('sku_id');
        $totalStock = (int) $stockBalances->sum('available_qty');

        $chatter = DB::table('audit_logs')
            ->leftJoin('users', 'users.id', '=', 'audit_logs.user_id')
            ->where(function ($q) use ($product) {
                $q->where(fn ($sub) => $sub->where('entity_type', 'Product')->where('entity_id', $product->id))
                  ->orWhere(fn ($sub) => $sub->where('entity_type', 'Sku')->whereIn('entity_id', $product->skus->pluck('id')));
            })
            ->orderByDesc('audit_logs.created_at')
            ->limit(15)
            ->get(['audit_logs.*', 'users.name as actor_name']);

        return view('admin.store.products.show', compact('product', 'stockBalances', 'totalStock', 'chatter'));
    }

    public function updateStock(Request $request, int $id, StockService $stockService)
    {
        $validated = $request->validate([
            'sku_id' => 'required|integer',
            'available_qty' => 'required|integer|between:0,1000000',
            'notes' => 'nullable|string|max:500',
        ]);
        $product = Product::findOrFail($id);
        $sku = $product->skus()->findOrFail($validated['sku_id']);
        $locationId = Location::storeStockId();

        DB::transaction(function () use ($validated, $sku, $locationId, $stockService) {
            Sku::query()->lockForUpdate()->findOrFail($sku->id);
            $balance = StockBalance::forStore()->where('sku_id', $sku->id)->lockForUpdate()->first();
            $available = $balance?->available_qty ?? 0;
            $target = (int) $validated['available_qty'];
            $delta = $target + ($balance?->reserved_qty ?? 0) - ($balance?->physical_qty ?? 0);
            if ($delta === 0) {
                return;
            }

            $stockService->recordMovement($locationId, $sku->id, 'ADJUST', $delta, 'Sku', $sku->ulid, $validated['notes'] ?? 'Pembaruan stok produk');
            AuditLogger::log('product.stock_update', 'Sku', $sku->id, ['available_qty' => $available], ['available_qty' => $target, 'notes' => $validated['notes'] ?? null], auth()->id());
        });

        return redirect(route('admin.store.products.show', $id) . '#stok-' . $sku->id)
            ->with('success', "Stok {$sku->sku_code} telah diperbarui.");
    }

    public function edit(int $id)
    {
        $product = Product::with(['series', 'skus'])->findOrFail($id);
        $allSeries = Series::where('is_active', true)->get();

        return view('admin.store.products.edit', compact('product', 'allSeries'));
    }

    public function update(Request $request, int $id)
    {
        $product = Product::with('skus')->findOrFail($id);

        $request->validate(array_merge($this->productRules(), [
            'is_active' => 'nullable|boolean',
            'remove_gallery' => 'nullable|array',
            'remove_gallery.*' => 'string|max:500',
            'skus' => 'nullable|array',
            'skus.*.id' => 'nullable|exists:skus,id',
            'skus.*.sku_code' => 'required|string|max:50',
            'skus.*.name' => 'required|string|max:100',
            'skus.*.color' => 'nullable|string|max:50',
            'skus.*.size' => 'nullable|string|max:30',
            'skus.*.price_idr' => 'required|integer|between:0,100000000',
            'skus.*.cost_idr' => 'nullable|integer|between:0,100000000',
            'skus.*.barcode' => 'nullable|string|max:50',
            'skus.*.is_active' => 'nullable|boolean',
        ]), $this->messages());

        // Foto utama: file unggahan > URL manual > foto lama
        $primary = $product->primary_image;
        if ($request->hasFile('primary_image_file')) {
            $primary = ImageUploader::store($request->file('primary_image_file'), 'products');
        } elseif ($request->filled('primary_image')) {
            $primary = $request->primary_image;
        }
        if ($primary !== $product->primary_image) {
            ImageUploader::delete($product->primary_image);
        }

        // Galeri: hapus yang dicentang, tambah unggahan baru
        $removed = (array) $request->input('remove_gallery', []);
        $gallery = collect($product->gallery_images ?? [])->reject(fn ($img) => in_array($img, $removed, true))->values()->all();
        foreach ($removed as $img) {
            ImageUploader::delete($img);
        }
        foreach ((array) $request->file('gallery_files', []) as $file) {
            if (count($gallery) >= self::MAX_GALLERY) {
                break;
            }
            $gallery[] = ImageUploader::store($file, 'products');
        }

        $oldSnapshot = ['name' => $product->name, 'is_active' => $product->is_active, 'is_featured' => $product->is_featured];

        $product->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'series_id' => $request->series_id,
            'category' => $request->category,
            'material' => $request->material,
            'length_cm' => $request->length_cm,
            'size_chart' => $this->sizeChartFrom($request),
            'care_instructions' => $request->care_instructions,
            'description' => $request->description,
            'primary_image' => $primary,
            'gallery_images' => $gallery,
            'is_preorder' => (bool) $request->is_preorder,
            'preorder_lead_days' => $request->preorder_lead_days ?: 0,
            'is_active' => $request->has('is_active') ? (bool) $request->is_active : true,
            'is_featured' => (bool) $request->is_featured,
        ]);

        if ($request->has('skus')) {
            foreach ($request->skus as $skuData) {
                if (! empty($skuData['id'])) {
                    $sku = Sku::where('id', $skuData['id'])->where('product_id', $product->id)->first();
                    if ($sku) {
                        $sku->update([
                            'sku_code' => strtoupper($skuData['sku_code']),
                            'name' => $skuData['name'],
                            'color' => $skuData['color'] ?? $sku->color,
                            'size' => $skuData['size'] ?? $sku->size,
                            'price_idr' => $skuData['price_idr'],
                            'cost_idr' => $skuData['cost_idr'] ?? $sku->cost_idr,
                            'barcode' => $skuData['barcode'] ?? $sku->barcode,
                            'is_active' => isset($skuData['is_active']) ? (bool) $skuData['is_active'] : true,
                        ]);
                    }
                } else {
                    Sku::create([
                        'ulid' => (string) Str::ulid(),
                        'product_id' => $product->id,
                        'sku_code' => strtoupper($skuData['sku_code']),
                        'name' => $skuData['name'],
                        'color' => $skuData['color'] ?? null,
                        'size' => $skuData['size'] ?? 'All Size',
                        'price_idr' => $skuData['price_idr'],
                        'cost_idr' => $skuData['cost_idr'] ?? 0,
                        'barcode' => $skuData['barcode'] ?? null,
                        'image_url' => $product->primary_image,
                        'is_active' => true,
                    ]);
                }
            }
        }

        AuditLogger::log('product.update', 'Product', $product->id, $oldSnapshot, [
            'name' => $product->name,
            'is_active' => $product->is_active,
            'is_featured' => $product->is_featured,
        ], auth()->id());

        return redirect()->route('admin.store.products.show', $product->id)->with('success', "Produk '{$product->name}' berhasil diperbarui!");
    }

    private function productRules(): array
    {
        return [
            'name' => 'required|string|max:200',
            'series_id' => 'nullable|exists:series,id',
            'category' => 'required|string|max:50',
            'material' => 'nullable|string|max:150',
            'length_cm' => 'nullable|integer|between:20,250',
            'care_instructions' => 'nullable|string|max:1000',
            'description' => 'nullable|string|max:5000',
            'primary_image' => ['nullable', 'string', 'max:500', ImageUploader::pathRule()],
            'primary_image_file' => 'nullable|' . ImageUploader::RULE,
            'gallery_files' => 'nullable|array|max:' . self::MAX_GALLERY,
            'gallery_files.*' => ImageUploader::RULE,
            'is_preorder' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'preorder_lead_days' => 'nullable|integer|between:0,180',
            'size_chart' => 'nullable|array|max:8',
            'size_chart.*.size' => 'nullable|string|max:20',
            'size_chart.*.chest' => 'nullable|integer|between:40,250',
            'size_chart.*.length' => 'nullable|integer|between:20,250',
            'size_chart.*.sleeve' => 'nullable|integer|between:10,120',
        ];
    }

    private function messages(): array
    {
        return [
            'primary_image_file.image' => 'File foto utama harus berupa gambar.',
            'primary_image_file.max' => 'Ukuran foto utama maksimal 5 MB.',
            'gallery_files.*.image' => 'Setiap file galeri harus berupa gambar.',
            'gallery_files.*.max' => 'Ukuran setiap foto galeri maksimal 5 MB.',
            'skus.*.sku_code.unique' => 'Kode SKU sudah dipakai produk lain.',
        ];
    }

    /** Baris tabel ukuran yang kosong dibuang; null bila tidak ada isian. */
    private function sizeChartFrom(Request $request): ?array
    {
        $rows = collect((array) $request->input('size_chart', []))
            ->map(fn ($row) => [
                'size' => trim((string) ($row['size'] ?? '')),
                'chest' => isset($row['chest']) && $row['chest'] !== '' ? (int) $row['chest'] : null,
                'length' => isset($row['length']) && $row['length'] !== '' ? (int) $row['length'] : null,
                'sleeve' => isset($row['sleeve']) && $row['sleeve'] !== '' ? (int) $row['sleeve'] : null,
            ])
            ->filter(fn ($row) => $row['size'] !== '')
            ->values()
            ->all();

        return $rows ?: null;
    }
}
