<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'apartment_id',
        'user_id',
        'guest_name',
        'guest_email',
        'guest_phone',
        'check_in_date',
        'check_out_date',
        'base_price',
        'status',
        'tax',
        'total_price',
        'message',
        'invoice_number',
        'calling_status',

    ];

    public function apartment()
    {
        return $this->belongsTo(Apartment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

 public function maintaince(){
        return $this->hasMany(Maintaince::class, 'apartment_id', 'id');
    }

}
