<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'booking_id', 'booking_date', 'status', 'vehicle_id', 'driver_id',
        'customer_name', 'customer_phone', 'customer_email', 'customer_address',
        'trip_rent', 'payment_status', 'payment_method',
        'has_agent_commission', 'agent_name', 'agent_phone', 'agent_commission',
        'has_vendor_shared', 'vendor_name', 'vendor_vehicle_info', 'vendor_number_plate', 'vendor_driver_number', 'vendor_cost',
        'pickup_location', 'pickup_time', 'drop_location', 'drop_time', 'trip_notes', 'purpose',
    ];

    // protected $casts = [
    //     'booking_date' => 'timestamp',
    // ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id', 'id');
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'vehicle_id', 'id');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class, 'booking_id', 'id')->whereNotIn('title', ['Agent Commission', 'Vendor Cost']);
    }
}
