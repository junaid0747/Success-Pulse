<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseKeyAspects extends Model
{
    protected $fillable = [
        'course_id',
        'logo',
        'logo_alt',
        'title',
    ];
}
