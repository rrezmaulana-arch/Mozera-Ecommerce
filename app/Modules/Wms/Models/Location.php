<?php

namespace App\Modules\Wms\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    public const STORE_CODE = 'PUSAT';

    public static function storeStockId(): int
    {
        return static::query()->where('code', self::STORE_CODE)->firstOrFail()->id;
    }

    protected $fillable = ['code', 'name', 'type', 'address', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}

