<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
        protected $fillable = [
        'customer_id',
        'mobile_id',
        'quantity',
        'order_id'
    ];

    public function mobile()
    {
        return $this->belongsTo(Mobile::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
