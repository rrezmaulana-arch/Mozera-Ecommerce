<?php

namespace App\Modules\Crm\Services;

use App\Modules\Crm\Models\LoyaltyLedger;
use Illuminate\Support\Facades\DB;

class LoyaltyService
{
    public function getBalance(int $customerId): int
    {
        return (int) LoyaltyLedger::where('customer_id', $customerId)->sum('points');
    }

    public function awardPoints(int $customerId, int $orderAmountIdr, string $orderNumber): int
    {
        $points = (int) floor($orderAmountIdr / 10000);
        if ($points <= 0) {
            return 0;
        }

        // Idempoten: jangan terbitkan poin ganda untuk nomor order yang sama
        $alreadyAwarded = LoyaltyLedger::where('customer_id', $customerId)
            ->where('transaction_type', 'EARN_PURCHASE')
            ->where('reference_id', $orderNumber)
            ->exists();

        if ($alreadyAwarded) {
            return 0;
        }

        LoyaltyLedger::create([
            'customer_id' => $customerId,
            'points' => $points,
            'transaction_type' => 'EARN_PURCHASE',
            'reference_id' => $orderNumber,
            'notes' => "Poin otomatis dari transaksi order #{$orderNumber}",
            'created_at' => now(),
        ]);

        return $points;
    }

    public function redeemPoints(int $customerId, int $points, string $orderNumber): bool
    {
        if ($points <= 0) {
            return false;
        }

        return DB::transaction(function () use ($customerId, $points, $orderNumber) {
            // Kunci baris pelanggan agar tidak terjadi double-spend pada transaksi paralel
            \App\Modules\Core\Models\Customer::whereKey($customerId)->lockForUpdate()->first();

            $current = $this->getBalance($customerId);
            if ($current < $points) {
                return false;
            }

            LoyaltyLedger::create([
                'customer_id' => $customerId,
                'points' => -$points,
                'transaction_type' => 'REDEEM_ORDER',
                'reference_id' => $orderNumber,
                'notes' => "Penukaran poin untuk order #{$orderNumber}",
                'created_at' => now(),
            ]);

            return true;
        });
    }
}

