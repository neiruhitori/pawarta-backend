<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'firstname',
        'lastname',
        'telephone',
        'email',
        'password',
        'license',
        'license_period',
        'wa_message_limit',
        'email_message_limit',
        'access',
        'role',
        'verification_code'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'access' => 'array',
    ];

    public $timestamps = false;

    public function rents()
    {
        return $this->hasMany(Rent::class);
    }
}
