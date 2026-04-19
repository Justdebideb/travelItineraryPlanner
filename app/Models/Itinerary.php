<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Itinerary extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'description', 'cover_image', 
        'start_date', 'end_date', 'status', 'is_shared', 'share_token'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_shared' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($itinerary) {
            $itinerary->share_token = Str::random(32);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function destinations()
    {
        return $this->hasMany(Destination::class)->orderBy('order_index');
    }

    public function shares()
    {
        return $this->hasMany(ItineraryShare::class);
    }

    public function getTotalCostAttribute()
    {
        return $this->destinations->sum(function($destination) {
            return $destination->activities->sum('cost');
        });
    }

    public function getTotalActivitiesCountAttribute()
    {
        return $this->destinations->sum(function($destination) {
            return $destination->activities->count();
        });
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>', now());
    }
}
