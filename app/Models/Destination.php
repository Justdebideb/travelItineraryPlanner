<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'itinerary_id', 'location_name', 'country', 'arrival_date', 
        'departure_date', 'accommodation', 'notes', 'image', 'order_index'
    ];

    protected $casts = [
        'arrival_date' => 'date',
        'departure_date' => 'date',
    ];

    public function itinerary()
    {
        return $this->belongsTo(Itinerary::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class)->orderBy('scheduled_time');
    }

    public function getDurationAttribute()
    {
        return $this->arrival_date->diffInDays($this->departure_date);
    }
}
