<?php

namespace App\Domain\LMS\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'schedule_id',
        'title',
    ];
}

