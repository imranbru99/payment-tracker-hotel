<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerHotelCash extends Model
{
    protected $table = 'b0560_cash';

    protected $fillable = ['money_title', 'due_on', 'net_amount', 'tax_amount', 'currency_code', 'money_note'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
