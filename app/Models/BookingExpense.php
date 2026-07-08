<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingExpense extends Model
{
    public $timestamps = true;

    protected $fillable = ['booking_id', 'label', 'amount'];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id', 'id');
    }
}
