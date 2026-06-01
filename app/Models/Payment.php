<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    // ================== TABLE ==================
    protected $table = 'payments';

    // ================== FILLABLE ==================
    protected $fillable = [
        'order_id',
        'payment_method',
        'payment_status',
        'payment_proof',
        'paid_at',
    ];

    // ================== CAST ==================
    protected $casts = [
        'paid_at' => 'datetime',
    ];

    // ================== RELATION ==================
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}