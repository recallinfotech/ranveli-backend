<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_id',
        'amount',
        'currency',
        'method',
        'status',
        'gateway_response'
    ];

    protected $casts = [
        'amount' => 'float',
        'gateway_response' => 'array'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}

