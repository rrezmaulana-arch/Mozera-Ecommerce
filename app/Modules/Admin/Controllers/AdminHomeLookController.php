<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Models\Product;
use App\Modules\Shared\Media\ImageUploader;
use App\Modules\Store\Models\HomeLook;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Kelola konten "Try The Look" di beranda toko (dulu hardcode di ShopController).
 */
class AdminHomeLookController extends Controller
{
    private const IMAGE_FIELDS = ['front_image', 'side_image', 'back_image'];

    public function index()
    {
        $looks = HomeLook::with('product')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.store.looks.index', compact('looks'));
    }

    public function create()
    {
        return view('admin.store.looks.form', [
            'look' => new HomeLook(['is_active' => true, 'sort_order' => (HomeLook::max('sort_order') ?? 0) + 10]),
            'products' => $this->productOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $look = HomeLook::create($data);

        return redirect()->route('admin.store.looks.index')->with('success', "Look '{$look->title}' ditambahkan ke beranda.");
    }

    public function edit(int $id)
    {
        return view('admin.store.looks.form', [
            'look' => HomeLook::findOrFail($id),
            'products' => $this->productOptions(),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $look = HomeLook::findOrFail($id);
        $data = $this->validated($request, false, $look);
        $look->update($data);

        return redirect()->route('admin.store.looks.index')->with('success', "Look '{$look->title}' diperbarui.");
    }

    public function toggle(int $id)
    {
        $look = HomeLook::findOrFail($id);
        $look->update(['is_active' => ! $look->is_active]);

        return back()->with('success', "Look '{$look->title}' " . ($look->is_active ? 'ditampilkan' : 'disembunyikan') . '.');
    }

    public function destroy(int $id)
    {
        $look = HomeLook::findOrFail($id);
        foreach (self::IMAGE_FIELDS as $field) {
            ImageUploader::delete($look->{$field});
        }
        $look->delete();

        return back()->with('success', "Look '{$look->title}' dihapus.");
    }

    private function validated(Request $request, bool $creating, ?HomeLook $look = null): array
    {
        $rules = [
            'title' => 'required|string|max:150',
            'subtitle' => 'nullable|string|max:200',
            'product_id' => 'required|exists:products,id',
            'variant_sku' => 'nullable|string|max:60',
            'sort_order' => 'nullable|integer|between:0,100000',
            'is_active' => 'nullable|boolean',
        ];
        foreach (self::IMAGE_FIELDS as $field) {
            $rules[$field . '_file'] = 'nullable|' . ImageUploader::RULE;
            $rules[$field] = ['nullable', 'string', 'max:500', ImageUploader::pathRule()];
        }
        $request->validate($rules, [
            '*_file.image' => 'File harus berupa gambar.',
            '*_file.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $data = $request->only(['title', 'subtitle', 'product_id', 'variant_sku']);
        $data['sort_order'] = (int) $request->input('sort_order', 0);
        $data['is_active'] = $request->boolean('is_active');

        if (! empty($data['variant_sku'])) {
            $product = Product::with('skus')->find($data['product_id']);
            if (! $product?->skus->contains('sku_code', $data['variant_sku'])) {
                $data['variant_sku'] = null;
            }
        }

        foreach (self::IMAGE_FIELDS as $field) {
            $current = $look?->{$field};
            if ($request->hasFile($field . '_file')) {
                $data[$field] = ImageUploader::store($request->file($field . '_file'), 'looks');
            } elseif ($request->filled($field)) {
                $data[$field] = $request->input($field);
            } else {
                $data[$field] = $current;
            }
            if ($look && $data[$field] !== $current) {
                ImageUploader::delete($current);
            }
        }

        if (empty($data['front_image'])) {
            throw ValidationException::withMessages(['front_image_file' => 'Foto tampak depan wajib diunggah.']);
        }

        return $data;
    }

    private function productOptions()
    {
        return Product::with('skus:id,product_id,sku_code,name,color')->where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']);
    }
}
