<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;
    protected $fillable = [
        'name', 'slug', 'image', 'is_active',
        'has_server', 'server_label', 'description'
    ];

    public function nominals()
    {
        return $this->hasMany(Nominal::class);
    }
}
