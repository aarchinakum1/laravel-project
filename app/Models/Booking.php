<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'travel_package_id',
        'travel_date',
        'number_of_people',
        'total_amount',
        'status',
    ];

    protected $casts = [
        'travel_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    // Customer Relationship
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Travel Package Relationship
    public function travelPackage()
    {
        return $this->belongsTo(
            TravelPackage::class,
            'travel_package_id'
        );
    }
}
