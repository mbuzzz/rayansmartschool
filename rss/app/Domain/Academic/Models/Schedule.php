<?php

namespace App\Domain\Academic\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'study_group_id',
        'subject_id',
        'teacher_id',
        'day_of_week',
        'starts_at',
        'ends_at',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];
}

