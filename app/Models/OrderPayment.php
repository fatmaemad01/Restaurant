<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderPayment extends Model
{
     protected $fillable = [
        'order_id','method','status','reference','amount'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
