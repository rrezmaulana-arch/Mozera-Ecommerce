<?php

namespace App\Modules\Crm\Services;

use App\Modules\Crm\Models\ActionItem;
use App\Modules\Crm\Models\CustomerMetric;
use App\Modules\Crm\Models\FlowRun;
use App\Modules\Store\Models\ReturnRequest;
use App\Modules\Wms\Models\StockBalance;
use Illuminate\Support\Str;

class ActionItemService
{
    /**
     * Scans the system for daily decisions required by the business owner.
     */
    public function generateDailyDecisions(): int
    {
        $createdCount = 0;

        // 1. Check Low Stock (< 5 items)
        $lowStocks = StockBalance::forStore()->with('sku.product')
            ->whereHas('sku', fn ($sku) => $sku->where('is_active', true)->whereHas('product', fn ($product) => $product->where('is_active', true)))
            ->where('available_qty', '<=', 5)
            ->where('physical_qty', '>', 0)
            ->get();

        foreach ($lowStocks as $balance) {
            $sku = $balance->sku;
            if (!$sku) continue;

            $actionUrl = route('admin.store.products.show', $sku->product_id, false) . '#stok-' . $sku->id;
            $exists = ActionItem::where('category', 'REORDER_LOW_STOCK')
                ->where('status', 'pending')
                ->where('action_url', $actionUrl)
                ->exists();

            if (!$exists) {
                ActionItem::create([
                    'ulid' => (string) Str::ulid(),
                    'category' => 'REORDER_LOW_STOCK',
                    'priority' => 'high',
                    'title' => "Stok Menipis: {$sku->sku_code} ({$sku->name})",
                    'description' => "Tersisa {$balance->available_qty} unit yang bisa dijual. Periksa stok varian ini.",
                    'action_url' => $actionUrl,
                    'status' => 'pending',
                ]);
                $createdCount++;
            }
        }

        // 2. Pending Return Requests
        $pendingReturns = ReturnRequest::with('order')->where('status', 'submitted')->get();
        foreach ($pendingReturns as $return) {
            $exists = ActionItem::where('category', 'PENDING_RETURN')
                ->where('status', 'pending')
                ->where('action_url', 'like', "%{$return->id}%")
                ->exists();

            if (!$exists) {
                ActionItem::create([
                    'ulid' => (string) Str::ulid(),
                    'category' => 'PENDING_RETURN',
                    'priority' => 'high',
                    'title' => "Permintaan Retur Baru: Order #{$return->order->order_number}",
                    'description' => "Alasan: {$return->reason}. Pelanggan menunggu konfirmasi instruksi pengiriman barang.",
                    'action_url' => "/admin/store/returns/{$return->id}",
                    'status' => 'pending',
                ]);
                $createdCount++;
            }
        }

        // 3. Flow Runs Needing Approval
        $pendingFlows = FlowRun::with(['flow', 'customer'])->where('status', 'pending_approval')->get();
        foreach ($pendingFlows as $run) {
            $exists = ActionItem::where('category', 'FLOW_APPROVAL')
                ->where('status', 'pending')
                ->where('action_url', route('admin.crm.flows', ['run' => $run->id], false))
                ->exists();

            if (!$exists) {
                ActionItem::create([
                    'ulid' => (string) Str::ulid(),
                    'category' => 'FLOW_APPROVAL',
                    'priority' => 'medium',
                    'title' => "Persetujuan Kampanye: {$run->flow->name}",
                    'description' => "Pesan email untuk pelanggan {$run->customer->name} ({$run->customer->email}) menunggu persetujuan pemilik.",
                    'action_url' => route('admin.crm.flows', ['run' => $run->id], false),
                    'status' => 'pending',
                ]);
                $createdCount++;
            }
        }

        // 4. Win-back Opportunities (High-value at-risk customers)
        $atRiskVips = CustomerMetric::with('customer')
            ->where('segment', 'at_risk')
            ->where('monetary_total_idr', '>=', 1000000)
            ->take(5)
            ->get();

        foreach ($atRiskVips as $metric) {
            $customer = $metric->customer;
            if (!$customer) continue;

            $exists = ActionItem::where('category', 'WIN_BACK_OPPORTUNITY')
                ->where('status', 'pending')
                ->where('action_url', 'like', "%{$customer->id}%")
                ->exists();

            if (!$exists) {
                ActionItem::create([
                    'ulid' => (string) Str::ulid(),
                    'category' => 'WIN_BACK_OPPORTUNITY',
                    'priority' => 'medium',
                    'title' => "Peluang Win-Back: {$customer->name} (Total Belanja: Rp " . number_format($metric->monetary_total_idr, 0, ',', '.') . ")",
                    'description' => "Pelanggan sudah {$metric->recency_days} hari tidak berbelanja. Direkomendasikan kirim sapaan hangat atau preview koleksi baru.",
                    'action_url' => "/admin/crm/customers/{$customer->id}",
                    'status' => 'pending',
                ]);
                $createdCount++;
            }
        }

        return $createdCount;
    }
}
