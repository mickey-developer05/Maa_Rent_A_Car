<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'photo',
        'gender',
        'nid',
        'driving_license',
    ];
}
