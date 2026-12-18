<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_name',
        'user_email',
        'rating',
        'title',
        'comment',
        'is_verified_purchase',
        'status'
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_verified_purchase' => 'boolean'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

