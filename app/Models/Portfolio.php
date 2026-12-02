<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = [
        'title',
        'category',
        'description',
        'image',
        'is_featured'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];
}