<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'banner_image',
        'subcategories',
        'sort_order',
        'is_active',
        'seo_title',
        'seo_description'
    ];

    protected $casts = [
        'subcategories' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function subCategories()
    {
        return $this->hasMany(SubCategory::class)->orderBy('sort_order');
    }
}

