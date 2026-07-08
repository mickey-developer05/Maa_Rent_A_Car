<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleRent extends Model
{
    protected $fillable = [
        'vehicle_id',
        'period',
        'slug',
        'rent',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'id');
    }
}
