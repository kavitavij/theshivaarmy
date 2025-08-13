<?php

// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;
// use Illuminate\Foundation\Auth\User as Authenticatable; // important!
// use Illuminate\Notifications\Notifiable;
// class Admin extends Model
// {
//     protected $fillable = ['name', 'email', 'password', 'phone_number','type'];
//      protected $hidden = [
//         'password', 'remember_token',
//     ];
// }
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'phone_number', 'type'];

    protected $hidden = ['password', 'remember_token'];
}