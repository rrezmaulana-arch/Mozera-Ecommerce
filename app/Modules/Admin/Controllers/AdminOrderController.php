<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Models\Channel;
use App\Modules\Core\Models\Order;
use App\Modules\Core\Models\Shipment;
use App\Modules\Shared\Audit\AuditLogger;
use App\Modules\Shared\Outbox\DomainEventDispatcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $viewMode = $request->query('view') === 'kanban' ? 'kanban' : 'list';
        $channels = Channel::where('is_active', true)->get();

        if ($viewMode === 'kanban') {
            $allOrders = $this->filteredQuery($request)->latest()->limit(100)->get();
            $kanbanColumns = [
                'pending_payment' => ['label' => 'Menunggu Bayar', 'items' => $allOrders->where('status', 'pending_payment')],
                'prepare' => ['label' => 'Lunas & Disiapkan', 'items' => $allOrders->whereIn('status', ['paid', 'picking'])],
                'packed' => ['label' => 'Siap Dikirim', 'items' => $allOrders->where('status', 'packed')],
                'shipped' => ['label' => 'Dalam Pengiriman', 'items' => $allOrders->where('status', 'shipped')],
                'done' => ['label' => 'Terkirim / Selesai', 'items' => $allOrders->whereIn('status', ['delivered', 'completed'])],
            ];
            $orders = null;

            return view('admin.store.orders.index', compact('orders', 'channels', 'viewMode', 'kanbanColumns'));
        }

        $orders = $this->filteredQuery($request)->latest()->paginate(15)->withQueryString();
        $kanbanColumns = [];

        return view('admin.store.orders.index', compact('orders', 'channels', 'viewMode', 'kanbanColumns'));
    }

    public function export(Request $request)
    {
        $orders = $this->filteredQuery($request)->latest()->limit(5000)->get();
        $filename = 'pesanan-mozera-' . date('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Nomor Pesanan', 'Tanggal', 'Kanal', 'Pelanggan', 'Email', 'Kota', 'Jumlah Item', 'Total (IDR)', 'Status']);

            foreach ($orders as $ord) {
                fputcsv($out, [
                    $this->safeCsvCell($ord->order_number),
                    $ord->created_at->format('Y-m-d H:i'),
                    $this->safeCsvCell($ord->channel?->name ?? '-'),
                    $this->safeCsvCell($ord->customer_name),
                    $this->safeCsvCell($ord->customer_email),
                    $this->safeCsvCell($ord->shipping_city ?? '-'),
                    $ord->items->sum('quantity'),
                    $ord->grand_total_idr,
                    $this->safeCsvCell($ord->statusLabel()),
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function safeCsvCell(string $value): string
    {
        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }

    private function filteredQuery(Request $request)
    {
        $query = Order::with(['channel', 'customer', 'items']);

        if ($request->filled('channel_id')) {
            $query->where('channel_id', $request->channel_id);
        }

        if ($request->status === 'to_prepare') {
            $query->whereIn('status', ['paid', 'picking']);
        } elseif ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = '%' . $request->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', $search)
                  ->orWhere('customer_name', 'like', $search)
                  ->orWhere('customer_email', 'like', $search);
            });
        }

        return $query;
    }

    public function show(int $id)
    {
        $order = Order::with(['channel', 'customer', 'items.sku', 'payments', 'shipments'])->findOrFail($id);
        $chatter = DB::table('audit_logs')
            ->leftJoin('users', 'users.id', '=', 'audit_logs.user_id')
            ->where('audit_logs.entity_type', 'Order')
            ->where('audit_logs.entity_id', $order->id)
            ->orderByDesc('audit_logs.created_at')
            ->limit(20)
            ->get(['audit_logs.*', 'users.name as actor_name']);

        return view('admin.store.orders.show', compact('order', 'chatter'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUS_LABELS))],
            'tracking_number' => 'required_if:status,shipped|nullable|string|max:100',
            'courier_name' => 'nullable|string|max:50',
        ]);

        return DB::transaction(function () use ($data, $id) {
            $order = Order::query()->lockForUpdate()->findOrFail($id);
            $oldStatus = $order->status;
            $newStatus = $data['status'];

            if ($oldStatus === $newStatus) {
                return back()->with('info', 'Status pesanan sudah ' . $order->statusLabel() . '.');
            }

            if (! in_array($newStatus, $order->nextStatuses(), true)) {
                return back()->with('error', 'Perubahan status tersebut tidak diizinkan.');
            }

            $order->status = $newStatus;
            if ($newStatus === 'paid') {
                $order->paid_at ??= now();
            } elseif ($newStatus === 'cancelled') {
                $order->cancelled_at = now();
            }
            $order->save();

            if ($newStatus === 'paid') {
                $order->payments()->where('status', 'pending')->update(['status' => 'paid', 'paid_at' => $order->paid_at]);
            } elseif ($newStatus === 'cancelled') {
                $order->payments()->where('status', 'pending')->update(['status' => 'expired']);
            } elseif ($newStatus === 'shipped') {
                Shipment::updateOrCreate(['order_id' => $order->id], [
                    'courier_name' => $data['courier_name'] ?? $order->shipping_courier ?? 'JNE',
                    'tracking_number' => trim($data['tracking_number']),
                    'status' => 'in_transit',
                    'shipped_at' => now(),
                ]);
            } elseif ($newStatus === 'delivered') {
                $order->shipments()->update(['status' => 'delivered', 'delivered_at' => now()]);
            }

            if (in_array($newStatus, ['paid', 'packed', 'cancelled'], true)) {
                DomainEventDispatcher::publish("order.{$newStatus}", [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                ]);
            }

            AuditLogger::log('order.status_update', 'Order', $order->id, ['status' => $oldStatus], [
                'status' => $newStatus,
                'tracking_number' => $data['tracking_number'] ?? null,
                'courier_name' => $data['courier_name'] ?? null,
            ]);

            return back()->with('success', "Pesanan #{$order->order_number}: {$order->statusLabel()}.");
        });
    }
}
