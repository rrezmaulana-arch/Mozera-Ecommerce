<?php

namespace App\Modules\Store\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = [
        'eyebrow',
        'title',
        'subtitle',
        'cta_label',
        'cta_url',
        'secondary_label',
        'secondary_url',
        'media_path',
        'media_type', // image | video
        'display_mode', // cover | contain
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public static function seedDefaults(): void
    {
        if (static::query()->exists()) {
            return;
        }

        $slides = [
            [
                'eyebrow' => 'Heritage Campaign 2026',
                'title' => 'Modest Silhouettes, Crafted for Movement.',
                'subtitle' => 'Outerwear linen dan kimono bermotif edisi terbatas dari Indonesia—dirancang ringan, santun, dan menyatu dari pagi hingga malam.',
                'cta_label' => 'Belanja Koleksi',
                'cta_url' => '/collections',
                'secondary_label' => 'Try The Look',
                'secondary_url' => '#try-the-look',
                'media_path' => '/images/try-the-look/look2-sept-trench.webp',
                'media_type' => 'image',
                'display_mode' => 'cover',
                'sort_order' => 10,
            ],
            [
                'eyebrow' => 'PUSPA Botanical Series',
                'title' => 'Motif Flora Nusantara dalam Siluet Kimono.',
                'subtitle' => 'Potongan jatuh proporsional dengan lengan wudhu-friendly dan material rayon twill sejuk.',
                'cta_label' => 'Lihat Seri PUSPA',
                'cta_url' => '/collections?series=PUSPA',
                'secondary_label' => 'Cek Panduan Ukuran',
                'secondary_url' => '#fit-helper',
                'media_path' => '/images/try-the-look/look1-puspa-kimono.webp',
                'media_type' => 'image',
                'display_mode' => 'cover',
                'sort_order' => 20,
            ],
            [
                'eyebrow' => 'Promo Pelanggan Baru',
                'title' => 'Potongan 10% untuk Pesanan Pertama.',
                'subtitle' => 'Gunakan kode WELCOMEFRIDAY saat checkout. Pembayaran instan via QRIS & Virtual Account.',
                'cta_label' => 'Belanja Sekarang',
                'cta_url' => '/collections',
                'secondary_label' => null,
                'secondary_url' => null,
                'media_path' => '/images/try-the-look/look3-scarf-detail.webp',
                'media_type' => 'image',
                'display_mode' => 'cover',
                'sort_order' => 30,
            ],
        ];

        foreach ($slides as $slide) {
            static::create($slide + ['is_active' => true]);
        }
    }
}
