<?php

namespace App\Modules\Store\Services;

/**
 * Kalkulator ongkos kirim berbasis zona provinsi Indonesia + Gratis Ongkir otomatis.
 */
class ShippingRateService
{
    public const FREE_SHIPPING_THRESHOLD_IDR = 500000;

    public const BASE_RATES = [
        'JNE' => 15000,
        'SiCepat' => 18000,
        'J&T' => 16000,
    ];

    /**
     * Surcharge zona wilayah (Rp) di atas tarif dasar Jabodetabek.
     */
    public static function zoneSurcharge(?string $province): int
    {
        $p = strtolower(trim((string) $province));
        if ($p === '' || str_contains($p, 'jakarta') || str_contains($p, 'banten') || str_contains($p, 'jawa barat')) {
            return 0;
        }
        if (str_contains($p, 'jawa') || str_contains($p, 'yogyakarta') || str_contains($p, 'diy')) {
            return 5000;
        }
        if (str_contains($p, 'bali') || str_contains($p, 'sumatera') || str_contains($p, 'lampung') || str_contains($p, 'riau') || str_contains($p, 'jambi') || str_contains($p, 'bengkulu') || str_contains($p, 'aceh') || str_contains($p, 'bangka')) {
            return 12000;
        }
        if (str_contains($p, 'kalimantan') || str_contains($p, 'sulawesi') || str_contains($p, 'nusa tenggara') || str_contains($p, 'ntb') || str_contains($p, 'ntt')) {
            return 18000;
        }
        if (str_contains($p, 'papua') || str_contains($p, 'maluku')) {
            return 30000;
        }

        return 7000;
    }

    public static function calculate(string $courier, ?string $province, int $subtotalIdr): int
    {
        if ($subtotalIdr >= self::FREE_SHIPPING_THRESHOLD_IDR) {
            return 0;
        }

        $base = self::BASE_RATES[$courier] ?? self::BASE_RATES['JNE'];

        return $base + self::zoneSurcharge($province);
    }

    public static function ratesFor(?string $province, int $subtotalIdr): array
    {
        $rates = [];
        foreach (array_keys(self::BASE_RATES) as $courier) {
            $rates[$courier] = self::calculate($courier, $province, $subtotalIdr);
        }

        return $rates;
    }
}
