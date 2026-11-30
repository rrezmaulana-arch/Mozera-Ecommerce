<?php

namespace App\Modules\Store\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Models\Order;
use App\Modules\Core\Models\Product;
use App\Modules\Core\Models\Series;
use App\Modules\Core\Models\Sku;
use App\Modules\Store\Models\Drop;
use App\Modules\Store\Models\DropItem;
use App\Modules\Store\Models\HeroSlide;
use App\Modules\Store\Models\HomeLook;
use App\Modules\Store\Models\ProductReview;
use App\Modules\Store\Models\WaitlistEntry;
use App\Modules\Wms\Models\StockBalance;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ShopController extends Controller
{
    public function home()
    {
        $series = Series::where('is_active', true)
            ->withCount(['products' => fn ($products) => $products->where('is_active', true)
                ->whereHas('skus', fn ($skus) => $skus->where('is_active', true))])
            ->get();
        $featuredProducts = Product::where('is_active', true)
            ->with('series')->withWhereHas('skus', fn ($skus) => $skus->where('is_active', true))
            ->orderByDesc('is_featured')
            ->latest()
            ->take(8)
            ->get();

        $spotlightDrop = Drop::where('is_active', true)
            ->with(['items.sku.product'])
            ->latest('drop_time')
            ->first();

        $curatedLooks = HomeLook::active()
            ->with(['product' => fn ($q) => $q->where('is_active', true)->with(['series', 'skus' => fn ($s) => $s->where('is_active', true)])])
            ->get()
            ->map(function (HomeLook $look) {
                $product = $look->product;
                if (! $product || $product->skus->isEmpty()) {
                    return null;
                }
                $variant = $look->variant_sku ? $product->skus->firstWhere('sku_code', $look->variant_sku) : null;
                $vibe = $look->subtitle ?: collect([$product->material, \App\Modules\Shared\Money\Money::format($product->min_price)])->filter()->implode(' · ');

                return [
                    'title' => $look->title,
                    'type_label' => $product->series?->name ?? 'Modest Outerwear',
                    'vibe' => $vibe,
                    'model_image' => $look->front_image,
                    'side_image' => $look->side_image ?: $look->front_image,
                    'back_image' => $look->back_image ?: $look->front_image,
                    'product_url' => route('shop.product', array_filter(['slug' => $product->slug, 'variant' => $variant?->sku_code])),
                ];
            })->filter()->values();

        $heroSlides = HeroSlide::active()->get();

        return view('shop.home', compact('series', 'featuredProducts', 'curatedLooks', 'spotlightDrop', 'heroSlides'));
    }

    public function catalog(Request $request)
    {
        $query = Product::where('is_active', true)
            ->with('series')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withWhereHas('skus', fn ($skus) => $skus->where('is_active', true));

        $categories = (clone $query)->whereNotNull('category')->reorder()->distinct()->orderBy('category')->pluck('category');

        if ($request->filled('series')) {
            $query->whereHas('series', function ($q) use ($request) {
                $q->where('code', $request->series);
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = '%' . $request->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                  ->orWhere('description', 'like', $search)
                  ->orWhere('material', 'like', $search)
                  ->orWhereHas('skus', fn ($skus) => $skus->where('is_active', true)
                      ->where(fn ($variants) => $variants->where('color', 'like', $search)->orWhere('sku_code', 'like', $search)));
            });
        }

        if ($request->sort === 'price_asc') {
            $query->orderBy(Sku::select('price_idr')->whereColumn('product_id', 'products.id')->where('is_active', true)->orderBy('price_idr', 'asc')->limit(1), 'asc');
        } elseif ($request->sort === 'price_desc') {
            $query->orderBy(Sku::select('price_idr')->whereColumn('product_id', 'products.id')->where('is_active', true)->orderBy('price_idr', 'desc')->limit(1), 'desc');
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        $allSeries = Series::where('is_active', true)->get();

        return view('shop.catalog', compact('products', 'allSeries', 'categories'));
    }

    public function product(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['series', 'reviews'])->withWhereHas('skus', fn ($skus) => $skus->where('is_active', true))
            ->firstOrFail();

        $skuStock = StockBalance::forStore()->whereIn('sku_id', $product->skus->modelKeys())->pluck('available_qty', 'sku_id');

        $selectedSku = $product->skus->firstWhere('sku_code', request('variant'))
            ?? $product->skus->first(fn ($sku) => ($skuStock[$sku->id] ?? 0) > 0)
            ?? $product->skus->first();

        $relatedProducts = Product::where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('series_id', $product->series_id)
                  ->orWhere('category', $product->category);
            })
            ->withWhereHas('skus', fn ($skus) => $skus->where('is_active', true))
            ->take(4)
            ->get();

        return view('shop.product', compact('product', 'skuStock', 'relatedProducts', 'selectedSku'));
    }

    public function joinWaitlist(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $validated = $request->validate([
            'sku_id' => 'required|integer',
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:30',
        ]);

        $sku = $product->skus()->where('id', $validated['sku_id'])->where('is_active', true)->firstOrFail();
        $email = strtolower(trim($validated['email']));

        $exists = WaitlistEntry::where('sku_id', $sku->id)
            ->where('email', $email)
            ->whereNull('notified_at')
            ->exists();

        if (! $exists) {
            $dropId = DropItem::where('sku_id', $sku->id)
                ->whereHas('drop', fn ($q) => $q->where('is_active', true))
                ->value('drop_id');

            WaitlistEntry::create([
                'drop_id' => $dropId,
                'sku_id' => $sku->id,
                'name' => trim($validated['name']),
                'email' => $email,
                'phone' => ! empty($validated['phone']) ? trim($validated['phone']) : null,
                'consent_given' => true,
            ]);
        }

        return back()->with('success', "Anda terdaftar di waitlist {$sku->name}. Kami akan mengabari saat stok tersedia.");
    }

    public function storeReview(Request $request, string $slug)
    {
        // Honeypot anti-bot: jika terisi, abaikan diam-diam
        if ($request->filled('website')) {
            return back()->with('success', 'Terima kasih! Ulasan Anda telah diterima.');
        }

        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $validated = $request->validate([
            'customer_name' => 'required|string|max:120',
            'customer_email' => 'required|email|max:150',
            'order_number' => 'nullable|string|max:50',
            'rating' => 'required|integer|between:1,5',
            'reviewer_height_cm' => 'nullable|integer|between:135,200',
            'size_worn' => 'nullable|string|max:30',
            'fit_feedback' => 'required|in:pas,agak_panjang,agak_pendek',
            'comment' => 'required|string|min:10|max:1000',
        ]);

        $email = strtolower(trim($validated['customer_email']));

        $alreadyReviewed = ProductReview::where('product_id', $product->id)
            ->where('customer_email', $email)
            ->exists();
        if ($alreadyReviewed) {
            return back()->with('error', 'Anda sudah pernah mengirimkan ulasan untuk produk ini.');
        }

        $orderNumber = ! empty($validated['order_number']) ? strtoupper(trim($validated['order_number'])) : null;

        $isVerified = false;
        if ($orderNumber) {
            $isVerified = Order::where('order_number', $orderNumber)
                ->whereRaw('LOWER(customer_email) = ?', [$email])
                ->whereIn('status', ['paid', 'packed', 'shipped', 'delivered', 'completed'])
                ->exists();
        }

        ProductReview::create([
            'product_id' => $product->id,
            'customer_name' => trim($validated['customer_name']),
            'customer_email' => $email,
            'order_number' => $orderNumber,
            'rating' => (int) $validated['rating'],
            'reviewer_height_cm' => $validated['reviewer_height_cm'] ?? null,
            'size_worn' => ! empty($validated['size_worn']) ? trim($validated['size_worn']) : null,
            'fit_feedback' => $validated['fit_feedback'],
            'comment' => trim($validated['comment']),
            'is_verified' => $isVerified,
            'is_approved' => true,
        ]);

        return back()->with('success', 'Terima kasih! Ulasan Anda berhasil ditambahkan.');
    }

    public function robotsTxt(): Response
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /checkout/\nDisallow: /cart/\nSitemap: " . url('/sitemap.xml');
        return response($content, 200)->header('Content-Type', 'text/plain');
    }

    public function llmsTxt(): Response
    {
        $products = Product::where('is_active', true)->with('series')->get();
        $lines = $products->map(fn ($p) => "- {$p->name}" . ($p->series ? " ({$p->series->name})" : '') . ': ' . route('shop.product', $p->slug))->implode("\n");

        $content = "# MOZÉRA Knowledge Base\n\n" .
            "MOZÉRA adalah rumah modest fashion Indonesia yang berfokus pada outerwear kimono, trench linen, dan busana santun berpotongan wudhu-friendly.\n\n" .
            "## Katalog Aktif\n" .
            ($lines ?: "- Outerwear Kimono & Trench Linen") . "\n\n" .
            "## Layanan & Kebijakan\n" .
            "- Katalog lengkap: " . url('/collections') . "\n" .
            "- Ajukan retur atau penukaran ukuran: " . url('/returns') . "\n" .
            "- Lacak status dan nomor resi pesanan: " . url('/tracking') . "\n" .
            "- Gratis ongkir otomatis untuk belanja minimal Rp500.000.\n" .
            "- Pembayaran instan aman via QRIS, Virtual Account, & Kartu Kredit.\n";

        return response($content, 200)->header('Content-Type', 'text/plain');
    }

    public function sitemapXml(): Response
    {
        $products = Product::where('is_active', true)->whereHas('skus', fn ($skus) => $skus->where('is_active', true))->get();
        $allSeries = Series::where('is_active', true)->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        $xml .= '<url><loc>' . url('/') . '</loc><priority>1.0</priority></url>';
        $xml .= '<url><loc>' . url('/collections') . '</loc><priority>0.9</priority></url>';
        $xml .= '<url><loc>' . url('/bantuan') . '</loc><priority>0.7</priority></url>';

        foreach ($allSeries as $s) {
            $xml .= '<url><loc>' . e(route('shop.catalog', ['series' => $s->code])) . '</loc><priority>0.8</priority></url>';
        }

        foreach ($products as $p) {
            $lastmod = $p->updated_at ? '<lastmod>' . $p->updated_at->toAtomString() . '</lastmod>' : '';
            $xml .= '<url><loc>' . url('/products/' . $p->slug) . '</loc>' . $lastmod . '<priority>0.8</priority></url>';
        }

        $xml .= '</urlset>';
        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}

