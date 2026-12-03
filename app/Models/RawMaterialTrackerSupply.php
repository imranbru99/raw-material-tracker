<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RawMaterialTrackerSupply extends Model
{
    protected $table = 'b0158_supply';

    protected $fillable = ['item_name', 'sku_code', 'pack_qty', 'min_order', 'quality_ok', 'warehouse_name'];

    protected $casts = ['quality_ok' => 'boolean'];
}
