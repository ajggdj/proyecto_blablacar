<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    protected $fillable = [
    'user_id',
    'trip_id',
    'seats_reserved',
    'status'
    ];
}
