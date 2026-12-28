<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TravelPackage extends Model
{
    protected $fillable = [
        'destination',
        'duration_days',
        'travel_start_date',
        'travel_end_date',
        'season',
        'price_per_person',
        'available_seats',
        'status',
        'inclusions',
        'image',
    ];

    protected $casts = [
        'travel_start_date' => 'date',
        'travel_end_date' => 'date',
        'price_per_person' => 'decimal:2',
    ];
}
