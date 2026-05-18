<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estimate extends Model
{
    protected $fillable = ['name', 'inputs', 'results'];

    protected $casts = [
        'inputs'  => 'array',
        'results' => 'array',
    ];
}
