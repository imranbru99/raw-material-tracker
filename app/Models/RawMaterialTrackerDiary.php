<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RawMaterialTrackerDiary extends Model
{
    protected $table = 'b0158_diary';

    protected $fillable = ['location_name', 'entry_body', 'minutes_spent', 'next_step', 'happened_on', 'happened_at'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime'];
}
