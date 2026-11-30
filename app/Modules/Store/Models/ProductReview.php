<?php

namespace App\Modules\Store\Models;

use App\Modules\Core\Models\Product;
use Illuminate\Database\Eloquent\Model;

class ProductReview extends Model
{
    public const FIT_LABELS = [
        'pas' => 'Pas & Proporsional',
        'agak_panjang' => 'Agak Panjang',
        'agak_pendek' => 'Agak Pendek',
    ];

    protected $fillable = [
        'product_id',
        'customer_name',
        'customer_email',
        'order_number',
        'rating',
        'reviewer_height_cm',
        'size_worn',
        'fit_feedback',
        'comment',
        'is_verified',
        'is_approved',
    ];

    protected $casts = [
        'rating' => 'integer',
        'reviewer_height_cm' => 'integer',
        'is_verified' => 'boolean',
        'is_approved' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function fitLabel(): string
    {
        return self::FIT_LABELS[$this->fit_feedback] ?? 'Pas & Proporsional';
    }

    public static function seedDefaults(): void
    {
        if (static::query()->exists()) {
            return;
        }

        $samples = [
            ['puspa-floral-outer-kimono', 'Aulia R.', 'aulia@example.com', 5, 158, 'All Size', 'pas', 'Bahannya adem banget dan jatuhnya anggun di pertengahan betis. Dipakai seharian di acara keluarga tetap rapi tidak mudah kusut.'],
            ['puspa-floral-outer-kimono', 'Nadia P.', 'nadia@example.com', 5, 164, 'All Size', 'pas', 'Motif Sage Green-nya elegan dan tidak ramai. Lengan kimononya longgar jadi sangat mudah untuk wudhu.'],
            ['sept-drops-heritage-linen-trench', 'Siti K.', 'siti@example.com', 5, 155, 'All Size', 'pas', 'Linennya berstruktur tapi tetap ringan di bahu. Untuk tinggi 155 cm panjangnya pas banget tidak menyapu lantai.'],
            ['isla-geometrik-kimono-outer', 'Dina M.', 'dina@example.com', 5, 161, 'S/M', 'pas', 'Detail rumbai dan jatuhnya cantik sekali untuk layering. Warnanya lembut persis seperti di foto Try The Look.'],
        ];

        $products = Product::whereIn('slug', array_unique(array_column($samples, 0)))->get()->keyBy('slug');
        foreach ($samples as [$slug, $name, $email, $rating, $height, $size, $fit, $comment]) {
            $product = $products->get($slug);
            if (! $product) {
                continue;
            }
            static::create([
                'product_id' => $product->id,
                'customer_name' => $name,
                'customer_email' => $email,
                'rating' => $rating,
                'reviewer_height_cm' => $height,
                'size_worn' => $size,
                'fit_feedback' => $fit,
                'comment' => $comment,
                'is_verified' => true,
                'is_approved' => true,
            ]);
        }
    }
}
