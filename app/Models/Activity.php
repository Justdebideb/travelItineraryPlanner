<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination_id', 'title', 'description', 'scheduled_time', 
        'duration_minutes', 'category', 'cost', 'image'
    ];

    protected $casts = [
        'scheduled_time' => 'datetime',
        'cost' => 'decimal:2',
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}
