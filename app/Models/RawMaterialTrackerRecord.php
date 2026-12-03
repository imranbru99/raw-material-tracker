<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RawMaterialTrackerRecord extends Model
{
    protected $table = 'b0158_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'unit_cost', 'priority_band', 'window_start'];

    protected $casts = ['unit_cost' => 'decimal:2', 'window_start' => 'datetime'];
}
