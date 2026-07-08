<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuotationRow extends Model
{
    public $timestamps  = true;
    protected $fillable = ['quotation_id', 'values'];
    protected $casts    = ['values' => 'array'];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }
}
