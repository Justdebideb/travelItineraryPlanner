<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ItineraryShare extends Model
{
    use HasFactory;

    protected $fillable = [
        'itinerary_id', 'shared_with_user_id', 'shared_with_email', 'token', 'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($share) {
            $share->token = Str::random(64);
            $share->expires_at = now()->addDays(7);
        });
    }

    public function itinerary()
    {
        return $this->belongsTo(Itinerary::class);
    }

    public function sharedWithUser()
    {
        return $this->belongsTo(User::class, 'shared_with_user_id');
    }

    public function isValid()
    {
        return $this->expires_at->isFuture();
    }
}
