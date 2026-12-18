<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SectionBanner extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_key',
        'slot_number',
        'title',
        'subtitle',
        'image',
        'mobile_image',
        'link',
        'is_active',
    ];

    protected $casts = [
        'slot_number' => 'integer',
        'is_active' => 'boolean',
    ];
}

