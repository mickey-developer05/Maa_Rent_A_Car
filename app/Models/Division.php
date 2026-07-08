<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'menu_title',
        'slug',
        'section_title',
        'reference',
        'date',
        'regarding_name',
        'regarding_email',
        'regarding_description',
        'terms_conditions',
        'order',
        'status',
    ];

    public function rents()
    {
        return $this->hasMany(DivisionRent::class, 'division_id', 'id');
    }
}
