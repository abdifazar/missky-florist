<?php

namespace App\Models;
use App\Models\BouquetProduct;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
     protected $fillable = [
    'user_id',
    'employee_id',
    'product_id',
    'status',
    'is_read',
    'is_read_user',
    'is_read_employee',
];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function product()
{
    return $this->belongsTo(
        BouquetProduct::class,
        'product_id'
    );

}
}