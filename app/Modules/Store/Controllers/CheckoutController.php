<?php

namespace App\Modules\Store\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Models\Channel;
use App\Modules\Core\Models\Customer;
use App\Modules\Core\Models\Order;
use App\Modules\Core\Models\OrderItem;
use App\Modules\Core\Models\Payment;
use App\Modules\Crm\Models\Consent;
use App\Modules\Crm\Services\LoyaltyService;
use App\Modules\Shared\Outbox\DomainEventDispatcher;
use App\Modules\Store\Models\Cart;
use App\Modules\Store\Models\Voucher;
use App\Modules\Store\Models\VoucherRedemption;
use App\Modules\Store\Services\ShippingRateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    private const COURIER_RATES = ['JNE' => 15000, 'SiCepat' => 18000, 'J&T' => 16000];
    public const POINT_VALUE_IDR = 1000;

    public function checkLoyalty(Request $request, LoyaltyService $loyaltyService)
    {
        $data = $request->validate([
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:30',
        ]);

        $customer = Customer::where('email', strtolower(trim($data['email'])))
            ->where('is_active', true)
            ->first();

        if (! $customer || ! $this->phoneMatches($customer->phone, $data['phone'])) {
            return response()->json([
                'points' => 0,
                'point_value_idr' => self::POINT_VALUE_IDR,
                'max_discount_idr' => 0,
            ]);
        }

        $points = max(0, $loyaltyService->getBalance($customer->id));

        return response()->json([
            'points' => $points,
            'point_value_idr' => self::POINT_VALUE_IDR,
            'max_discount_idr' => $points * self::POINT_VALUE_IDR,
        ]);
    }

    private function phoneMatches(?string $storedPhone, ?string $inputPhone): bool
    {
        $stored = preg_replace('/\D/', '', (string) $storedPhone);
        $input = preg_replace('/\D/', '', (string) $inputPhone);
        if (strlen($stored) < 4 || strlen($input) < 4) {
            return false;
        }
        $normStored = str_starts_with($stored, '62') ? '0' . substr($stored, 2) : $stored;
        $normInput = str_starts_with($input, '62') ? '0' . substr($input, 2) : $input;

        return $normStored === $normInput || (strlen($input) === 4 && str_ends_with($normStored, $input));
    }

    public function index(Request $request)
    {
        $sessionId = (app()->environment('testing') && $request->header('X-Session-ID'))
            ? $request->header('X-Session-ID')
            : $request->session()->getId();

        $cart = Cart::where('session_id', $sessionId)->with('items.sku.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('shop.cart')->with('error', 'Keranjang Anda masih kosong.');
        }

        $appliedVoucherCode = $request->session()->get('applied_voucher');
        $voucher = null;
        $discountIdr = 0;

        if ($appliedVoucherCode) {
            $voucher = Voucher::where('code', $appliedVoucherCode)->first();
            if ($voucher && $voucher->isUsableBy($cart->total, auth()->id())) {
                $discountIdr = $voucher->calculateDiscount($cart->total);
            } else {
                $voucher = null;
                $request->session()->forget('applied_voucher');
            }
        }

        $province = $request->old('shipping_province', 'DKI Jakarta');
        $courierRates = ShippingRateService::ratesFor($province, $cart->total);
        $shippingCostIdr = $courierRates[$request->old('shipping_courier', 'JNE')] ?? $courierRates['JNE'];
        $freeShippingThreshold = ShippingRateService::FREE_SHIPPING_THRESHOLD_IDR;

        return view('shop.checkout', compact('cart', 'voucher', 'discountIdr', 'shippingCostIdr', 'courierRates', 'freeShippingThreshold'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_email' => 'required|email|max:150',
            'customer_phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[1-9][0-9]{6,11}$/'],
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:100',
            'shipping_province' => 'required|string|max:100',
            'shipping_courier' => 'required|string|in:JNE,SiCepat,J&T',
            'notes' => 'nullable|string|max:500',
            'marketing_consent' => 'nullable|boolean',
        ], [
            'customer_phone.regex' => 'Format nomor WhatsApp / telepon tidak valid (contoh: 081234567890).',
            'shipping_courier.in' => 'Pilihan kurir pengiriman harus salah satu dari: JNE, SiCepat, atau J&T.',
            'shipping_address.max' => 'Alamat pengiriman maksimal 500 karakter.',
            'notes.max' => 'Catatan pesanan maksimal 500 karakter.',
        ]);

        $sessionId = (app()->environment('testing') && $request->header('X-Session-ID'))
            ? $request->header('X-Session-ID')
            : $request->session()->getId();

        try {
            $order = DB::transaction(function () use ($request, $sessionId) {
                $cart = Cart::where('session_id', $sessionId)->with('items.sku.product')->lockForUpdate()->first();
                if (! $cart || $cart->items->isEmpty()) {
                    return null;
                }

                foreach ($cart->items as $item) {
                    if (! $item->sku?->is_active || ! $item->sku->product?->is_active) {
                        throw new \RuntimeException('Varian tidak tersedia. Hapus produk tersebut dari keranjang lalu coba lagi.');
                    }
                }

                $chWeb = Channel::where('code', 'web')->firstOrFail();

                // 1. Resolve or create customer
                $customer = Customer::firstOrCreate(
                    ['email' => strtolower(trim($request->customer_email))],
                    [
                        'name' => trim($request->customer_name),
                        'phone' => trim($request->customer_phone),
                    ]
                );

                // Record consent
                Consent::updateOrCreate(
                    ['customer_id' => $customer->id, 'consent_type' => 'transactional_email'],
                    ['is_granted' => true, 'version' => 'v1.0', 'ip_address' => $request->ip(), 'updated_at' => now()]
                );
                Consent::updateOrCreate(
                    ['customer_id' => $customer->id, 'consent_type' => 'marketing_email'],
                    ['is_granted' => (bool)$request->marketing_consent, 'version' => 'v1.0', 'ip_address' => $request->ip(), 'updated_at' => now()]
                );

                // 2. Compute amounts & validate voucher
                $subtotalIdr = $cart->total;
                $appliedVoucherCode = $request->session()->get('applied_voucher');
                $voucher = null;
                $voucherDiscountIdr = 0;

                if ($appliedVoucherCode) {
                    $voucher = Voucher::where('code', $appliedVoucherCode)->first();
                    if ($voucher) {
                        if (! $voucher->isUsableBy($subtotalIdr, $customer->id)) {
                            throw new \RuntimeException('Voucher tidak valid, telah kedaluwarsa, atau kuota telah habis.');
                        }
                        $voucherDiscountIdr = $voucher->calculateDiscount($subtotalIdr);
                    }
                }

                // 2b. Optional Loyalty Points redemption (1 poin = Rp 1.000, maks 50% dari sisa subtotal)
                $loyaltyService = app(LoyaltyService::class);
                $loyaltyDiscountIdr = 0;
                $pointsToRedeem = 0;
                if ($request->boolean('use_loyalty_points') && $this->phoneMatches($customer->phone, $request->customer_phone)) {
                    $availablePoints = max(0, $loyaltyService->getBalance($customer->id));
                    $remainingSubtotal = max(0, $subtotalIdr - $voucherDiscountIdr);
                    $maxLoyaltyDiscount = (int) floor($remainingSubtotal * 0.5);
                    $maxRedeemablePoints = (int) floor($maxLoyaltyDiscount / self::POINT_VALUE_IDR);
                    $pointsToRedeem = min($availablePoints, $maxRedeemablePoints);
                    $loyaltyDiscountIdr = $pointsToRedeem * self::POINT_VALUE_IDR;
                }

                $discountIdr = $voucherDiscountIdr + $loyaltyDiscountIdr;
                $shippingCostIdr = ShippingRateService::calculate($request->shipping_courier, $request->shipping_province, $subtotalIdr);
                $grandTotalIdr = max(0, $subtotalIdr - $discountIdr + $shippingCostIdr);

                // 3. Create Order
                $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(5));

                if ($pointsToRedeem > 0) {
                    if (! $loyaltyService->redeemPoints($customer->id, $pointsToRedeem, $orderNumber)) {
                        throw new \RuntimeException('Saldo poin loyalitas tidak mencukupi.');
                    }
                }

                $order = Order::create([
                    'ulid' => (string) Str::ulid(),
                    'order_number' => $orderNumber,
                    'channel_id' => $chWeb->id,
                    'customer_id' => $customer->id,
                    'customer_name' => trim($request->customer_name),
                    'customer_email' => $customer->email,
                    'customer_phone' => trim($request->customer_phone),
                    'shipping_address' => $request->shipping_address,
                    'shipping_city' => $request->shipping_city,
                    'shipping_province' => $request->shipping_province,
                    'shipping_courier' => $request->shipping_courier,
                    'shipping_service' => 'REG',
                    'subtotal_idr' => $subtotalIdr,
                    'discount_idr' => $discountIdr,
                    'shipping_cost_idr' => $shippingCostIdr,
                    'grand_total_idr' => $grandTotalIdr,
                    'status' => 'pending_payment',
                    'notes' => $request->notes,
                ]);

                // 4. Order Items
                foreach ($cart->items as $cartItem) {
                    $sku = $cartItem->sku;
                    OrderItem::create([
                        'order_id' => $order->id,
                        'sku_id' => $sku->id,
                        'sku_code' => $sku->sku_code,
                        'product_name' => $sku->product->name,
                        'variant_name' => trim(($sku->color ?? '') . ' ' . ($sku->size ?? '')),
                        'unit_price_idr' => $sku->price_idr,
                        'cost_idr' => $sku->cost_idr,
                        'quantity' => $cartItem->quantity,
                        'subtotal_idr' => $sku->price_idr * $cartItem->quantity,
                    ]);
                }

                // 5. Voucher redemption (Atomic increment with quota check)
                if ($voucher && $voucherDiscountIdr > 0) {
                    if ($voucher->quota !== null) {
                        $updated = DB::table('vouchers')
                            ->where('id', $voucher->id)
                            ->where('used_count', '<', $voucher->quota)
                            ->increment('used_count');

                        if (! $updated) {
                            throw new \RuntimeException('Kuota voucher telah habis saat proses checkout.');
                        }
                    } else {
                        $voucher->increment('used_count');
                    }

                    VoucherRedemption::create([
                        'voucher_id' => $voucher->id,
                        'order_id' => $order->id,
                        'customer_id' => $customer->id,
                        'discount_idr' => $voucherDiscountIdr,
                    ]);
                }

                // 6. Payment placeholder
                Payment::create([
                    'ulid' => (string) Str::ulid(),
                    'order_id' => $order->id,
                    'gateway' => 'midtrans',
                    'amount_idr' => $grandTotalIdr,
                    'status' => 'pending',
                    'idempotency_key' => 'IDEMP-' . $order->order_number,
                ]);

                // 7. Reserve stock within the checkout transaction
                DomainEventDispatcher::publish('order.created', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                ]);

                $cart->items()->whereKey($cart->items->modelKeys())->delete();

                return $order;
            });

            if (! $order) {
                return redirect()->route('shop.cart')->with('error', 'Keranjang belanja kosong.');
            }

            $request->session()->forget('applied_voucher');

            return redirect()->route('shop.order.payment', ['ulid' => $order->ulid]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Checkout processing error: ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            $errLower = strtolower($e->getMessage());
            $friendlyMessage = (str_contains($errLower, 'varian tidak tersedia') || str_contains($errLower, 'stok tidak mencukupi') || str_contains($errLower, 'voucher') || str_contains($errLower, 'kuota'))
                ? $e->getMessage()
                : 'Maaf, terjadi kendala saat memproses pesanan Anda. Silakan coba beberapa saat lagi.';

            return back()->with('error', $friendlyMessage)->withInput();
        }
    }
}

