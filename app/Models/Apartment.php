<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apartment extends Model
{
    protected $fillable = [
        'name',
        'short_description',
        'description',
        'price_per_night',
        'max_guests',
        'bedrooms',
        'bathrooms',
        'square_feet',
        'min_stay',
        'status',
        'is_featured',
        'latitude',
        'longitude',
        'full_address',
    ];

    public function galleries()
    {
        return $this->hasMany(ApartmentGallery::class, 'apartment_id', 'id');
    }

    public function apartment_amenities()
    {
        return $this->hasMany(ApartmentAmenities::class, 'apartment_id', 'id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'apartment_id', 'id');
    }

    public function loves()
    {
        return $this->hasMany(AppartmentLove::class, 'apartment_id', 'id');
    }

    public function maintaince(){
        return $this->hasMany(Maintaince::class, 'apartment_id', 'id');
    }
}
