<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerHotelRecord extends Model
{
    protected $table = 'b0560_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'opened_on', 'handler_name', 'balance_due'];

    protected $casts = ['checked_in' => 'boolean', 'opened_on' => 'date', 'balance_due' => 'decimal:2'];
}
