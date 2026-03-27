<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'total_amount',
        'payment_method',
        'shipping_address',
        'phone_number', // NEW: Added phone number
    ];

    // An order belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // An order can have many payments
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // REQUIRED FOR DASHBOARD: An order has many order items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // NEW: An order has many reviews
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}