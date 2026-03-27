<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id', // Added for Google SSO
        'phone',     
        'city',      
        'address',   
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // ==============================
    // RELATIONSHIPS
    // ==============================

    // A User has many Orders
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // A User allows many Reviews
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    
    // Helper to check if user is admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}