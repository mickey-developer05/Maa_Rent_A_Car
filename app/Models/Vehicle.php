<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'code',
        'model_id',
        'year',
        'seating_capacity',
        'license_plate',
        'chassis_number',
        'thumbnail',
        'features',
        'gallery',
        'fuel',
        'description',
        'transmission',
    ];

    public function model()
    {
        return $this->belongsTo(VehicleModel::class);
    }

    public function reservation()
    {
        return $this->hasOne(Reservation::class)->whereNot('status', 2)->latest('id');
    }

    public function quotationManagements()
    {
        return $this->hasMany(QuotationManagement::class, 'vehicle_id');
    }

    public function management()
    {
        return $this->hasMany(QuotationManagement::class, 'quotation_id');
    }

    public function rents()
    {
        return $this->hasMany(VehicleRent::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($vehicle) {
            $vehicle->management()->each(function ($item) {
                $item->delete();
            });

            $vehicle->reservations()->each(function ($reservation) {
                $reservation->delete();
            });

            $vehicle->rents()->each(function ($rent) {
                $rent->delete();
            });

            $vehicle->quotationManagements()->each(function ($item2) {
                $item2->delete();
            });
        });
    }

    public function divisionalRents()
    {
        return $this->hasMany(DivisionRent::class, 'vehicle_id', 'id');
    }

    protected $casts = [
        'features' => 'array',
        'gallery'  => 'array',
    ];
}
