<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'address',
        'payment',
        'status',
        'total_price',
        'is_contacted',
    ];

    // RELASI USER
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // RELASI ITEM
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // RELASI PAYMENT
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}