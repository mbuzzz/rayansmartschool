<?php

namespace App\Domain\Settings\Models;

use Illuminate\Database\Eloquent\Model;

class GradingSystem extends Model
{
    protected $fillable = ['code', 'name', 'schema'];

    protected $casts = [
        'schema' => 'array',
    ];
}

