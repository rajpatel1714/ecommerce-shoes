<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'base_price', 'discount_percent', 'image', 'stock',
        'brand_id', 'category_id', 'is_active'
    ];

    public function getDiscountedPriceAttribute()
    {
        $discount = (float) ($this->discount_percent ?? 0);
        $discount = max(0, min(90, $discount));
        $price = (float) $this->base_price;
        return round($price * (1 - $discount / 100), 2);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
}
