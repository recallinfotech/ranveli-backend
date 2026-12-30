<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'sku',
        'category_id',
        'sub_category_id',
        'collection_id',
        'brand_id',
        'description',
        'mrp',
        'selling_price',
        'discount',
        'rating',
        'reviews_count',
        'fabric',
        'pattern',
        'fit',
        'occasion',
        'care_instructions',
        'highlights',
        'stock',
        'hsn_code',
        'gst_rate',
        'tax_included',
        'is_new_arrival',
        'is_trending',
        'is_bestseller',
        'is_featured',
        'is_active'
    ];

    protected $casts = [
        'highlights' => 'array',
        'mrp' => 'float',
        'selling_price' => 'float',
        'discount' => 'integer',
        'rating' => 'float',
        'reviews_count' => 'integer',
        'stock' => 'integer',
        'gst_rate' => 'float',
        'tax_included' => 'boolean',
        'is_new_arrival' => 'boolean',
        'is_trending' => 'boolean',
        'is_bestseller' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('status', 'approved');
    }

    public function wishlistItems()
    {
        return $this->hasMany(WishlistItem::class);
    }
}

