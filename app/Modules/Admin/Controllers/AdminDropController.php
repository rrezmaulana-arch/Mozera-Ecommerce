<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Models\Sku;
use App\Modules\Shared\Audit\AuditLogger;
use App\Modules\Store\Models\Drop;
use App\Modules\Store\Models\DropItem;
use App\Modules\Store\Models\WaitlistEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdminDropController extends Controller
{
    public function index()
    {
        $drops = Drop::with(['items.sku.product'])->latest()->paginate(10);
        $waitlists = WaitlistEntry::with(['drop', 'sku.product'])->latest()->paginate(15);
        $skus = Sku::with('product')->where('is_active', true)->get();

        return view('admin.store.drops.index', compact('drops', 'waitlists', 'skus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:drops,code|max:50',
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'drop_time' => 'required|date',
            'sku_id' => 'required|exists:skus,id',
            'drop_quota' => 'required|integer|between:1,100000',
        ]);

        $drop = Drop::create([
            'ulid' => (string) Str::ulid(),
            'code' => strtoupper(trim($request->code)),
            'title' => $request->title,
            'description' => $request->description,
            'drop_time' => $request->drop_time,
            'is_active' => true,
        ]);

        DropItem::create([
            'drop_id' => $drop->id,
            'sku_id' => $request->sku_id,
            'drop_quota' => $request->drop_quota,
        ]);

        return redirect()->route('admin.store.drops.index')->with('success', "Drop {$drop->title} berhasil dijadwalkan.");
    }

    public function toggle(int $id)
    {
        $drop = Drop::findOrFail($id);
        $old = $drop->is_active;
        $drop->update(['is_active' => ! $old]);

        AuditLogger::log('drop.toggle', 'Drop', $drop->id, ['is_active' => $old], ['is_active' => $drop->is_active], auth()->id());

        return back()->with('success', "Drop '{$drop->title}' " . ($drop->is_active ? 'diaktifkan' : 'dinonaktifkan') . '.');
    }

    public function markNotified(int $waitlistId)
    {
        $entry = WaitlistEntry::with('sku.product')->findOrFail($waitlistId);
        if (! $entry->notified_at) {
            try {
                $productName = $entry->sku?->product?->name ?? 'Produk MOZÉRA';
                $url = $entry->sku?->product ? route('shop.product', $entry->sku->product->slug) : url('/collections');
                Mail::raw(
                    "Halo {$entry->name},\n\nKabar baik! {$productName} ({$entry->sku?->name}) yang Anda tunggu kini telah tersedia kembali.\nBelanja sekarang: {$url}\n\nSalam hangat,\nMOZÉRA",
                    fn ($m) => $m->to($entry->email)->subject("Stok Tersedia: {$productName} — MOZÉRA")
                );
            } catch (\Throwable $e) {
                Log::warning('Waitlist mail failed: ' . $e->getMessage(), ['waitlist_id' => $entry->id]);
            }
            $entry->update(['notified_at' => now()]);
        }

        return back()->with('success', "Notifikasi restock untuk {$entry->name} telah diproses.");
    }
}

