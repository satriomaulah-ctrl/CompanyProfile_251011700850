<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentEvent extends Model
{
    protected $fillable = ['shipment_id', 'location', 'description', 'occurred_at'];

    protected $casts = ['occurred_at' => 'datetime'];
}
