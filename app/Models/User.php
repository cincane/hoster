<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable 
//implements MustVerifyEmail
{
    use Notifiable;

    protected $fillable = [
        'name',
        'username',
        'city',
        'phone',
        'email',
        'password',
        'role',
    ];

    protected $hidden = ['password', 'remember_token'];

    // Mutator: selalu hash password saat diset
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::needsRehash($value) ? Hash::make($value) : $value;
    }
}
