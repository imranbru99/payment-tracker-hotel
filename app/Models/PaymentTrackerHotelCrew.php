<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerHotelCrew extends Model
{
    protected $table = 'b0560_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'hired_on', 'hours_week', 'active_crew', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}
