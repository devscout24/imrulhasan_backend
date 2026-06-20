<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppartmentLove extends Model
{
    protected $table = 'appartment_love';

    protected $fillable = [
        'user_id',
        'apartment_id',
        'is_loved',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function apartment()
    {
        return $this->belongsTo(Apartment::class);
    }
}
