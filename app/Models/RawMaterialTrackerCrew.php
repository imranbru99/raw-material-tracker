<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RawMaterialTrackerCrew extends Model
{
    protected $table = 'b0158_crew';

    protected $fillable = ['role_title', 'shift_name', 'hourly_rate', 'hired_on', 'hours_week', 'overtime_ok'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
