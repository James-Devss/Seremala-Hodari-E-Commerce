<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price', 
    ];

    // ==============================
    // RELATIONSHIPS
    // ==============================

    // This item belongs to a specific Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // This item is linked to a specific Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}