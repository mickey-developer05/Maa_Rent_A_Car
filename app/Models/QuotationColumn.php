<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuotationColumn extends Model
{
    protected $fillable = ['title', 'quotation_id', 'parent_id', 'slug', 'order', 'status'];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class, 'quotation_id', 'id');
    }

    public function parent()
    {
        return $this->belongsTo(QuotationColumn::class, 'parent_id', 'id');
    }

    public function children()
    {
        return $this->hasMany(QuotationColumn::class, 'parent_id', 'id');
    }
}
