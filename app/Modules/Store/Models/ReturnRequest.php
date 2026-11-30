<?php

namespace App\Modules\Store\Models;

use App\Modules\Core\Models\Customer;
use App\Modules\Core\Models\Order;
use App\Modules\Core\Models\Sku;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ReturnRequest extends Model
{
    public const ACTIVE_STATUSES = ['submitted', 'approved', 'received', 'received_quarantine', 'inspected_passed'];

    public const STATUS_LABELS = [
        'submitted' => 'Diajukan',
        'approved' => 'Disetujui',
        'received' => 'Barang diterima',
        'received_quarantine' => 'Barang diterima',
        'inspected_passed' => 'Lolos pemeriksaan',
        'inspected_rejected' => 'Ditolak',
        'completed' => 'Selesai',
    ];

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function nextStatuses(): array
    {
        return match ($this->status) {
            'submitted' => ['approved', 'inspected_rejected'],
            'approved' => ['received_quarantine', 'inspected_rejected'],
            'received', 'received_quarantine' => ['inspected_passed', 'inspected_rejected'],
            'inspected_passed' => ['completed'],
            default => [],
        };
    }

    protected $fillable = [
        'ulid',
        'order_id',
        'customer_id',
        'status',
        'reason',
        'notes',
        'photo_url',
        'admin_notes',
        'return_tracking_number',
        'received_at',
        'completed_at',
    ];

    protected $casts = [
        'received_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function ($item) {
            if (empty($item->ulid)) {
                $item->ulid = (string) Str::ulid();
            }
        });
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(ReturnItem::class);
    }
}

