<?php

use App\Modules\Core\Models\Order;
use App\Modules\Crm\Models\FlowRun;
use App\Modules\Shared\Outbox\DomainEventDispatcher;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * Batalkan pesanan pending_payment yang melewati batas waktu (default 24 jam)
 * dan lepaskan reservasi stoknya secara otomatis.
 */
Artisan::command('orders:expire-pending {--hours=24}', function () {
    $hours = max(1, (int) $this->option('hours'));
    $cutoff = now()->subHours($hours);
    $expiredCount = 0;

    Order::where('status', 'pending_payment')
        ->where('created_at', '<=', $cutoff)
        ->orderBy('id')
        ->chunkById(50, function ($orders) use (&$expiredCount) {
            foreach ($orders as $candidate) {
                DB::transaction(function () use ($candidate, &$expiredCount) {
                    $order = Order::whereKey($candidate->id)->lockForUpdate()->first();
                    if (! $order || $order->status !== 'pending_payment') {
                        return;
                    }

                    $order->update([
                        'status' => 'cancelled',
                        'cancelled_at' => now(),
                    ]);
                    $order->payments()->where('status', 'pending')->update(['status' => 'expired']);

                    DomainEventDispatcher::publish('order.cancelled', [
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                        'reason' => 'auto_expired',
                    ]);
                    $expiredCount++;
                });
            }
        });

    $this->info("Pesanan kedaluwarsa dibatalkan: {$expiredCount}");
})->purpose('Batalkan pesanan pending_payment yang lewat batas waktu dan lepaskan stok');

/**
 * Eksekusi antrean CRM FlowRun yang berstatus scheduled/approved dan sudah waktunya dikirim.
 */
Artisan::command('crm:process-flows', function () {
    $sentCount = 0;

    FlowRun::with(['flow', 'customer'])
        ->whereIn('status', ['scheduled', 'approved'])
        ->where(function ($q) {
            $q->whereNull('scheduled_for')->orWhere('scheduled_for', '<=', now());
        })
        ->orderBy('id')
        ->limit(100)
        ->get()
        ->each(function (FlowRun $run) use (&$sentCount) {
            if (! $run->customer || ! $run->flow?->is_active) {
                $run->update(['status' => 'skipped']);
                return;
            }

            try {
                Mail::raw(
                    "Halo {$run->customer->name},\n\nTerima kasih telah berbelanja di MOZÉRA. Kunjungi koleksi terbaru kami di " . url('/collections') . ".\n\nSalam hangat,\nTim MOZÉRA",
                    fn ($m) => $m->to($run->customer->email)->subject($run->flow->name . ' — MOZÉRA')
                );
            } catch (\Throwable $e) {
                Log::warning('CRM FlowRun mail fallback: ' . $e->getMessage(), ['flow_run_id' => $run->id]);
            }

            $run->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);
            $sentCount++;
        });

    $this->info("CRM FlowRun diproses: {$sentCount}");
})->purpose('Jalankan antrean kampanye email CRM yang sudah terjadwal atau disetujui');

Schedule::command('orders:expire-pending')->hourly();
Schedule::command('crm:process-flows')->everyFifteenMinutes();
