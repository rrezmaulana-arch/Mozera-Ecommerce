<?php

namespace App\Modules\Store\Models;

use App\Modules\Core\Models\Product;
use Illuminate\Database\Eloquent\Model;

class HomeLook extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'product_id',
        'variant_sku',
        'front_image',
        'side_image',
        'back_image',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Look bawaan (dulu hardcode). Hanya dibuat bila tabel masih kosong dan produknya ada.
     */
    public static function seedDefaults(): void
    {
        if (static::query()->exists()) {
            return;
        }

        $defaults = [
            ['a-1', 'Heritage Parang Trench Outer', 'sept-drops-heritage-linen-trench', null],
            ['a-2', 'PUSPA Indigo Navy Kimono', 'puspa-floral-outer-kimono', 'Indigo Navy'],
            ['a-3', 'PUSPA Sage Green Kimono', 'puspa-floral-outer-kimono', 'Sage Green'],
            ['a-4', 'PUSPA Terracotta Kimono', 'puspa-floral-outer-kimono', 'Terracotta'],
            ['b-1', 'ISLA Sage Fringe Kimono', 'isla-geometrik-kimono-outer', null],
            ['b-2', 'Ivory Sand Lace Fringe Outer', 'isla-geometrik-kimono-outer', null],
            ['b-3', 'Burgundy Wine Fringe Kimono', 'isla-geometrik-kimono-outer', null],
            ['b-4', 'Midnight Indigo Fringe Outer', 'isla-geometrik-kimono-outer', null],
        ];

        $products = Product::with('skus')->whereIn('slug', array_unique(array_column($defaults, 2)))->get()->keyBy('slug');
        if ($products->isEmpty()) {
            return;
        }

        foreach ($defaults as $order => [$photo, $title, $slug, $color]) {
            $product = $products->get($slug);
            if (! $product) {
                continue;
            }
            $base = '/images/models/model-' . $photo;
            static::create([
                'title' => $title,
                'product_id' => $product->id,
                'variant_sku' => $color ? $product->skus->firstWhere('color', $color)?->sku_code : null,
                'front_image' => $base . '-front.png',
                'side_image' => $base . '-side.png',
                'back_image' => $base . '-back.png',
                'sort_order' => ($order + 1) * 10,
                'is_active' => true,
            ]);
        }
    }
}
