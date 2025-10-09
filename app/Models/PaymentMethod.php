<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = ['display_name', 'type', 'status', 'badge', 'rekening', 'qris_file'];
    public $timestamps = false;

    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class, 'payment_method_id');
    }
}
