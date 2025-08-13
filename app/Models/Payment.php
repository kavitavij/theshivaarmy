<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'collector_id',
        'admin_id',
        'amount',
        'date',
        'payment_mode',
        'user_name',
        'user_place'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function collector()
    {
        return $this->belongsTo(Collector::class);
    }
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}
