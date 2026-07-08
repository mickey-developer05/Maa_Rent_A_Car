<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseLabel extends Model
{
    public $timestamps = true;

    protected $fillable = ['title', 'amount'];
}
