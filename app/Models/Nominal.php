<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nominal extends Model
{
    protected $fillable = ['label', 'amount', 'price', 'badge'];
    public $timestamps = false;

    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class, 'nominal_id');
    }
}
