<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Design extends Model
{
    protected $fillable = [
        'name',
        'sign_text',
        'font_family',
        'color',
        'size',
        'intensity',
        'animation',
        'price',
        'session_id'
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];
}
