<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    // ================== TABLE ==================
    protected $table = 'order_items';

    // ================== FILLABLE ==================
    protected $fillable = [
    'order_id',
    'product_id',
    'quantity',
    'price',
    'request'
];

    // ================== RELATION ==================

    // Relasi ke Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi ke Product (BouquetProduct)
    public function product()
    {
        return $this->belongsTo(BouquetProduct::class, 'product_id');
    }

    // ================== ACCESSOR (OPSIONAL) ==================

    // Total harga per item (qty * price)
    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->price;
    }
}