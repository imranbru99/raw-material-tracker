<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RawMaterialTrackerParty extends Model
{
    protected $table = 'b0158_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'credit_ok', 'account_note', 'condition_note'];

    protected $casts = ['credit_ok' => 'boolean'];
}
