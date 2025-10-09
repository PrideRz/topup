<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nominal extends Model
{
    protected $fillable = [
        'game_id', 'name', 'price', 'description'
    ];
    public $timestamps = true;

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class, 'nominal_id');
    }
}
