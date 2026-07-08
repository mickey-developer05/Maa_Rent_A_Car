<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DivisionRent extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'city_id',
        'division_id',
        'vehicle_id',
        'drop_price',
        'round_price',
        'order',
        'status',
    ];

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id', 'id');
    }

    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id', 'id');
    }
}
