<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderReturn extends Model
{
    use HasFactory;

    protected $table = 'returns';

    protected $fillable = [
        'order_id',
        'status',
        'reason',
        'comments',
        'refund_amount'
    ];

    protected $casts = [
        'refund_amount' => 'float'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}

