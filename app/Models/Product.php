<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'stock_quantity',
        'image',
        'status',
    ];

    protected $casts = [
        'status'         => 'boolean',
        'price'          => 'float',
        'discount_price' => 'float',
        'stock_quantity' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function cartItems()
    {
        return $this->hasMany(Cart::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Helper: get selling price (discount or original)
    public function getSellingPriceAttribute(): float
    {
        return $this->discount_price ?? $this->price;
    }

    // Helper: get average rating
    public function getAverageRatingAttribute(): float
    {
        return round($this->approvedReviews()->avg('rating') ?? 0, 1);
    }

    // Helper: check if in stock
    public function getInStockAttribute(): bool
    {
        return $this->stock_quantity > 0;
    }
}
