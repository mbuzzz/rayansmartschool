<?php

namespace App\Domain\Academic\Models;

use Illuminate\Database\Eloquent\Model;

class StudyGroup extends Model
{
    protected $fillable = [
        'name',
        'academic_period_id',
    ];
}

