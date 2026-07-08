<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleBrand extends Model
{
    protected $fillable = [
        'title',
        'slug',
    ];

    public function models()
    {
        return $this->hasMany(VehicleModel::class, 'brand_id');
    }

    public function vehicles()
    {
        return $this->hasManyThrough(
            Vehicle::class,
            VehicleModel::class,
            'brand_id',
            'model_id',
            'id',
            'id'
        );
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($brand) {
            $brand->models()->each(function ($model) {
                $model->delete();
            });
        });
    }
}