<?php

namespace App\Models;

use MongoDB\Laravel\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $collection = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'current_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'current_token',
    ];

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }
}
