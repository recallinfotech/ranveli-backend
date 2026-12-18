<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'courier_name',
        'tracking_number',
        'status',
        'tracking_events'
    ];

    protected $casts = [
        'tracking_events' => 'array'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}

