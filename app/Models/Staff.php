<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Staff extends Authenticatable
{
    protected $table = 'staff';

    protected $fillable = [
        'staff_id',
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = ['password'];
}
