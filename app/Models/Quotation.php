<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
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

    public function columns()
    {
        return $this->hasMany(QuotationColumn::class, 'quotation_id', 'id');
    }

    public function rows()
    {
        return $this->hasMany(QuotationRow::class);
    }
}
