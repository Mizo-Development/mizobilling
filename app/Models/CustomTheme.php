<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomTheme extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'author',
        'description',
        'css',
        'preview',
    ];

    protected $casts = [
        'preview' => 'array',
    ];
}
