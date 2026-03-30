<?php

namespace App\Domain\Academic\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'code',
        'name',
        'metas',
    ];

    protected $casts = [
        'metas' => 'array',
    ];
}

