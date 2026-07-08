<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'title',
    ];

    public function divisionRents()
    {
        return $this->hasMany(DivisionRent::class, 'city_id', 'id');
    }
}
