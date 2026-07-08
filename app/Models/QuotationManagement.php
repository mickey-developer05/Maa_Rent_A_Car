<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuotationManagement extends Model
{
    public $table = 'quotation_managements';

    protected $fillable = ['quotation_id', 'destination_id', 'vehicle_id', 'drop', 'up_down'];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class, 'quotation_id');
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'destination_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }
}