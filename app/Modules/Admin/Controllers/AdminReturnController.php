<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Store\Models\ReturnRequest;
use App\Modules\Wms\Models\Location;
use App\Modules\Wms\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminReturnController extends Controller
{
    public function index(Request $request)
    {
        $returns = ReturnRequest::with(['order', 'customer', 'items.sku'])->latest()->paginate(15);
        return view('admin.store.returns.index', compact('returns'));
    }

    public function show(int $id)
    {
        $return = ReturnRequest::with(['order.items', 'customer', 'items.sku'])->findOrFail($id);

        return view('admin.store.returns.show', compact('return'));
    }

    public function updateStatus(Request $request, int $id, StockService $stockService)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(ReturnRequest::STATUS_LABELS))],
            'admin_notes' => 'nullable|string|max:1000',
            'restock' => 'nullable|boolean',
        ]);

        return DB::transaction(function () use ($id, $data, $stockService) {
            $return = ReturnRequest::with(['items', 'order'])->lockForUpdate()->findOrFail($id);
            $status = $data['status'];
            if ($status !== $return->status && ! in_array($status, $return->nextStatuses(), true)) {
                return back()->with('error', 'Perubahan status retur tersebut tidak diizinkan.');
            }

            if ($status === 'received_quarantine') {
                $return->received_at ??= now();
            } elseif ($status === 'completed') {
                $return->completed_at ??= now();
            }

            if ($status === 'inspected_passed' && ($data['restock'] ?? false)) {
                foreach ($return->items->where('disposition', '!=', 'restocked') as $item) {
                    $stockService->recordMovement(
                        Location::storeStockId(),
                        $item->sku_id,
                        'RETURN_IN',
                        $item->quantity,
                        'ReturnRequest',
                        $return->ulid,
                        "Stok retur pesanan #{$return->order->order_number}"
                    );
                    $item->update(['disposition' => 'restocked']);
                }
            }

            $return->status = $status;
            $return->admin_notes = $data['admin_notes'] ?? null;
            $return->save();

            return back()->with('success', 'Pengajuan retur diperbarui.');
        });
    }
}
