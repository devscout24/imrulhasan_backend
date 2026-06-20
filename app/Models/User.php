<?php

namespace App\Models;

use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements JWTSubject
{

    use  HasRoles, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'first_name',
        'last_name',
        'deletion_reason',
        'email',
        'phone',
        'password',
        'profile_photo',
        'role',
        'status',
        'otp',
        'otp_expired_at',
        'otp_verified_at',
        'password_reset_token',
        'password_reset_token_expires_at',
        'terms_and_conditions',
        'address',
        'zipcode',
        'last_login_at',
        'emaergency_contact_name',
        'emaergency_contact_number',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    // implement 2 methods for token get
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

  public function bookings()
    {
        return $this->hasMany(Booking::class, 'user_id', 'id');
    }

    public function lovedApartments()
    {
        return $this->hasMany(AppartmentLove::class, 'user_id', 'id');
    }


     public function maintaince(){
        return $this->hasMany(Maintaince::class, 'apartment_id', 'id');
    }

}
