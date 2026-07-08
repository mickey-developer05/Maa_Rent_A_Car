<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'email',
        'phone',
        'link',
        'thumbnail',
        'description',
        'expiry',
    ];
}
