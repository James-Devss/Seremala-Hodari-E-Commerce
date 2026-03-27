<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon; // <-- Make sure Carbon is available for date math

class Product extends Model
{
    use HasFactory;

    // Fields that you can save via a form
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

    // ==============================
    // RELATIONSHIPS
    // ==============================

    public function category()
    {
        return $this->belongsTo(Category::class); 
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class); 
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // ==============================
    // HELPER METHODS & ACCESSORS
    // ==============================

    /**
     * Check if the product is in stock
     */
    public function inStock()
    {
        return $this->stock_quantity > 0;
    }

    /**
     * Get the current active price (considers discount)
     */
    public function getActivePriceAttribute()
    {
        if ($this->discount_price && $this->discount_price < $this->price) {
            return $this->discount_price;
        }
        return $this->price;
    }

    /**
     * NEW: Check if the product was added recently (within the last 14 days)
     */
    public function getIsNewAttribute()
    {
        // Change '14' to however many days you want a product to be considered "New"
        return $this->created_at >= now()->subDays(14);
    }
}