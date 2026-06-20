<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintaince extends Model
{
    protected $table = 'maintainces';
    protected $guarded = [];

    public function apartment()
    {
        return $this->belongsTo(Apartment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookings()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function category()
    {
        return $this->belongsTo(AmenitiesCategories::class, 'amenity_category_id');
    }
}
