<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // ✅ Use this, not Model
use Illuminate\Notifications\Notifiable;

class Collector extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'password',
        'type'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}