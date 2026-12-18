<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'min_order_value',
        'max_discount',
        'description',
        'expires_at',
        'usage_count',
        'usage_limit',
        'is_active'
    ];

    protected $casts = [
        'discount_value' => 'float',
        'min_order_value' => 'float',
        'max_discount' => 'float',
        'expires_at' => 'datetime',
        'usage_count' => 'integer',
        'usage_limit' => 'integer',
        'is_active' => 'boolean'
    ];
}

