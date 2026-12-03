<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerHotelSupply extends Model
{
    protected $table = 'b0560_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'next_delivery', 'preferred', 'quality_ok', 'warehouse_name'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
