<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'request'
    ];

    public function product()
    {
        return $this->belongsTo(BouquetProduct::class, 'product_id');
    }
}