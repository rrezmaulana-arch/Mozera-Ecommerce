<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Core\Models\Order;
use App\Modules\Wms\Models\StockBalance;
use App\Modules\Wms\Models\StockReservation;
use App\Modules\Wms\Models\StockMovement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WmsLedgerAndStockReservationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_stock_movement_ledger_is_immutable_and_cannot_be_deleted_or_updated(): void
    {
        $movement = StockMovement::firstOrFail();

        // Attempting to update a movement must trigger exception
        $updateFailed = false;
        try {
            DB::table('stock_movements')->where('id', $movement->id)->update(['quantity' => 999]);
        } catch (\Throwable $e) {
            $updateFailed = true;
            $this->assertStringContainsString('STOCK_MOVEMENT_IMMUTABLE', $e->getMessage());
        }
        $this->assertTrue($updateFailed, 'Ledger movement update should be prevented by trigger.');

        // Attempting to delete a movement must trigger exception
        $deleteFailed = false;
        try {
            DB::table('stock_movements')->where('id', $movement->id)->delete();
        } catch (\Throwable $e) {
            $deleteFailed = true;
            $this->assertStringContainsString('STOCK_MOVEMENT_IMMUTABLE', $e->getMessage());
        }
        $this->assertTrue($deleteFailed, 'Ledger movement delete should be prevented by trigger.');
    }

    public function test_store_order_packing_fulfills_stock_and_shipping_records_resi(): void
    {
        $staff = User::where('role', 'store_admin')->firstOrFail();
        $order = Order::where('order_number', 'ORD-20261115-002')->firstOrFail();
        $reservation = StockReservation::where('order_id', $order->id)->firstOrFail();
        $balance = StockBalance::forStore()->where('sku_id', $reservation->sku_id)->firstOrFail();

        $this->actingAs($staff)->post(route('admin.store.orders.update-status', $order->id), [
            'status' => 'packed',
        ])->assertSessionHas('success');

        $this->assertSame('fulfilled', $reservation->fresh()->status);
        $this->assertSame($balance->physical_qty - $reservation->quantity, $balance->fresh()->physical_qty);
        $this->assertSame($balance->available_qty, $balance->fresh()->available_qty);

        $this->post(route('admin.store.orders.update-status', $order->id), [
            'status' => 'shipped',
            'tracking_number' => 'SHIP-1234',
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('shipments', ['order_id' => $order->id, 'tracking_number' => 'SHIP-1234', 'status' => 'in_transit']);
    }
}
