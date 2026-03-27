<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',         // Links to the Order being delivered
        'delivery_address', // Full text address
        'status',           // 'processing', 'shipped', 'delivered'
        'expected_date',    // When will it arrive?
    ];

    // ==============================
    // CASTS
    // ==============================
    
    // This tells Laravel to treat 'expected_date' as a real Date object,
    // so you can format it easily in your HTML (e.g., $delivery->expected_date->format('d M Y'))
    protected $casts = [
        'expected_date' => 'date',
    ];

    // ==============================
    // RELATIONSHIPS
    // ==============================

    // A Delivery belongs to ONE Order
    public function order()
    {
        return $this->belongsTo(Order::class); //
    }
}