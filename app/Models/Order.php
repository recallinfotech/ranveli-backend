<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_mobile',
        'shipping_address',
        'subtotal',
        'discount_amount',
        'coupon_code',
        'shipping_fee',
        'tax_amount',
        'total_amount',
        'payment_method',
        'payment_status',
        'order_status',
        'tracking_number',
        'courier_name',
        'estimated_delivery',
        'delivered_date',
        'status_history'
    ];

    protected $casts = [
        'shipping_address' => 'array',
        'status_history' => 'array',
        'subtotal' => 'float',
        'discount_amount' => 'float',
        'shipping_fee' => 'float',
        'tax_amount' => 'float',
        'total_amount' => 'float',
        'estimated_delivery' => 'date',
        'delivered_date' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }

    public function returns()
    {
        return $this->hasMany(OrderReturn::class);
    }
}

