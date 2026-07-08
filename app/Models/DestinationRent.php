<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DestinationRent extends Model
{
    public $timestamps = true;

    protected $fillable = ['from', 'to', 'rent'];

    public function fromLocation()
    {
        return $this->belongsTo(City::class, 'from', 'id');
    }

    public function toLocation()
    {
        return $this->belongsTo(City::class, 'to', 'id');
    }
}
