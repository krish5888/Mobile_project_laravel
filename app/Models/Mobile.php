<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobile extends Model
{
    protected $fillable = [
        'brand_id',
        'mobile_name',
        'price',
        'ram',
        'storage',
        'quantity'
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
