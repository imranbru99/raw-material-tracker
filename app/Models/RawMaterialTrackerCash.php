<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RawMaterialTrackerCash extends Model
{
    protected $table = 'b0158_cash';

    protected $fillable = ['money_title', 'method_name', 'reference_code', 'late_fee', 'approved_flag', 'money_note'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
