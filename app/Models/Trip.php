<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    public function user(){
        return $this->belongsTo(User::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    protected $fillable = [
    'user_id',
    'origin',
    'destination',
    'date',
    'time',
    'price',
    'seats_available',
    'distance',
    'duration',
    'route_index',
    'route_polyline',
];

    
}
