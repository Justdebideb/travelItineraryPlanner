<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'profile_photo', 'is_active'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function itineraries()
    {
        return $this->hasMany(Itinerary::class);
    }

    public function sharedItineraries()
    {
        return $this->belongsToMany(Itinerary::class, 'itinerary_shares', 'shared_with_user_id', 'itinerary_id')
                    ->withPivot('token', 'expires_at')
                    ->withTimestamps();
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isTraveler()
    {
        return $this->role === 'traveler';
    }

    public function isViewer()
    {
        return $this->role === 'viewer';
    }
}
