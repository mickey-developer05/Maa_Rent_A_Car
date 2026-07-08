<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleModel extends Model
{
    protected $fillable = [
        'brand_id',
        'title',
        'slug',
    ];

    public function brand()
    {
        return $this->belongsTo(VehicleBrand::class);
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class, 'model_id');
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            $model->vehicles()->each(function ($vehicle) {
                $vehicle->delete();
            });
        });
    }
}