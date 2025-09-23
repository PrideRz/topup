<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'game_id',
        'nominal_id',
        'payment_method_id',
        'amount',
        'price',
        'status',
    ];

    public function nominal()
    {
        return $this->belongsTo(\App\Models\Nominal::class, 'nominal_id');
    }

    public function paymentMethod()
    {
        return $this->belongsTo(\App\Models\PaymentMethod::class, 'payment_method_id');
    }
}
