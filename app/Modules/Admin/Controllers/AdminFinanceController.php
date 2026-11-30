<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Models\Order;
use App\Modules\Core\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class AdminFinanceController extends Controller
{
    private const PAID_STATUSES = ['paid', 'picking', 'packed', 'shipped', 'delivered', 'completed'];

    public function index()
    {
        $paidOrders = Order::whereIn('status', self::PAID_STATUSES);

        $grossRevenue = (int) (clone $paidOrders)->sum('grand_total_idr');
        $totalDiscount = (int) (clone $paidOrders)->sum('discount_idr');
        $totalShipping = (int) (clone $paidOrders)->sum('shipping_cost_idr');
        $productRevenue = (int) (clone $paidOrders)->sum('subtotal_idr');
        $orderCount = (int) (clone $paidOrders)->count();

        $totalCogs = (int) OrderItem::whereHas('order', fn ($q) => $q->whereIn('status', self::PAID_STATUSES))
            ->selectRaw('COALESCE(SUM(cost_idr * quantity), 0) as cogs')
            ->value('cogs');

        $grossProfit = max(0, $productRevenue - $totalDiscount - $totalCogs);
        $marginPct = ($productRevenue - $totalDiscount) > 0
            ? round(($grossProfit / ($productRevenue - $totalDiscount)) * 100, 1)
            : 0.0;

        $byChannel = Order::whereIn('orders.status', self::PAID_STATUSES)
            ->join('channels', 'channels.id', '=', 'orders.channel_id')
            ->selectRaw('channels.name as channel_name, COUNT(orders.id) as orders_count, SUM(orders.grand_total_idr) as revenue_idr, SUM(orders.discount_idr) as discount_idr')
            ->groupBy('channels.id', 'channels.name')
            ->orderByDesc('revenue_idr')
            ->get();

        $byProduct = OrderItem::whereHas('order', fn ($q) => $q->whereIn('status', self::PAID_STATUSES))
            ->selectRaw('product_name, SUM(quantity) as qty_sold, SUM(subtotal_idr) as revenue_idr, SUM(cost_idr * quantity) as cogs_idr')
            ->groupBy('product_name')
            ->orderByDesc('revenue_idr')
            ->limit(10)
            ->get();

        return view('admin.finance.index', compact(
            'grossRevenue',
            'productRevenue',
            'totalDiscount',
            'totalShipping',
            'totalCogs',
            'grossProfit',
            'marginPct',
            'orderCount',
            'byChannel',
            'byProduct'
        ));
    }
}
