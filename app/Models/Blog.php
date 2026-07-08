<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'author_id',
        'title',
        'slug',
        'short_description',
        'description',
        'description',
        'thumbnail',
        'banner',
    ];

    public function author()
    {
        return $this->belongsTo(User::class);
    }
}