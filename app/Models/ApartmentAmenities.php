<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApartmentAmenities extends Model
{

    protected $fillable = [
        'apartment_id',
        'amenity_id',
        'amenities_category_id',
    ];

    public function apartment()
    {
        return $this->belongsTo(Apartment::class, 'apartment_id', 'id');
    }
    public function amenity()
    {
        return $this->belongsTo(AmenitiesFeature::class, 'amenity_id', 'id');
    }
}
