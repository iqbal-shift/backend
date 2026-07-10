<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    protected $fillable = [
        'futsal_venue_id',
        'name',
        'price_per_hour',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price_per_hour' => 'float',
    ];

    public function venue()
    {
        return $this->belongsTo(FutsalVenue::class, 'futsal_venue_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
