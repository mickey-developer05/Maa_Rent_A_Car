<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = ['location'];

    public function quotations()
    {
        return $this->hasMany(QuotationManagement::class, 'destination_id');
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($destination) {
            $destination->quotations()->each(function ($quotation) {
                $quotation->delete();
            });
        });
    }
}