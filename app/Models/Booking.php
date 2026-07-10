<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'field_id',
        'booking_code',
        'customer_name',
        'customer_whatsapp',
        'date',
        'start_time',
        'end_time',
        'duration_hours',
        'total_price',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
        'total_price' => 'float',
        'duration_hours' => 'integer',
    ];

    public function field()
    {
        return $this->belongsTo(Field::class);
    }
}
