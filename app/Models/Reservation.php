<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'vehicle_id',
        'user_id',
        'rent_id',
        'pick_up_location',
        'drop_off_location',
        'pick_up_time',
        'needs_borrowing',
        'borrowed_from',
        'borrowed_car_license_plate',
        'status',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function rent()
    {
        return $this->belongsTo(VehicleRent::class);
    }
}