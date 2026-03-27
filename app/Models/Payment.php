<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',              // Links to the specific Order
        'method',                // e.g., 'M-Pesa', 'PayPal'
        'transaction_id',        // Unique ID from M-Pesa (CheckoutRequestID)
        'amount',                // The amount actually paid
        'status',                // 'pending', 'completed', 'failed'
    ];

    // ==============================
    // RELATIONSHIPS
    // ==============================

    // A Payment belongs to ONE Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}