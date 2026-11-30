<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Crm\Models\LoyaltyLedger;

class CrmLoyaltyController extends Controller
{
    public function index()
    {
        $ledgers = LoyaltyLedger::with('customer')->latest('created_at')->paginate(20);
        $totalPointsIssued = (int) LoyaltyLedger::where('points', '>', 0)->sum('points');
        $totalPointsRedeemed = (int) abs(LoyaltyLedger::where('points', '<', 0)->sum('points'));

        $topEarners = LoyaltyLedger::with('customer')
            ->selectRaw('customer_id, SUM(points) as balance')
            ->groupBy('customer_id')
            ->havingRaw('SUM(points) > 0')
            ->orderByDesc('balance')
            ->take(5)
            ->get();

        return view('admin.crm.loyalty.index', compact('ledgers', 'totalPointsIssued', 'totalPointsRedeemed', 'topEarners'));
    }
}
