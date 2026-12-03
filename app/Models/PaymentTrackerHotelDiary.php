<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerHotelDiary extends Model
{
    protected $table = 'b0560_diary';

    protected $fillable = ['entry_title', 'owner_name', 'severity', 'witness_name', 'cost_impact', 'public_flag'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
