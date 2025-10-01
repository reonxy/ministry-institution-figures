<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faction extends Model
{
    protected $fillable = [
        'name',
        'category',
    ];

    public function figures() {
        return $this->hasMany(Figure::class);
    }
}
