<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerHotelParty extends Model
{
    protected $table = 'b0560_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'opened_on', 'channel_name', 'handler_name'];

    protected $casts = ['opened_on' => 'date'];
}
