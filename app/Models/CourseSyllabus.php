<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseSyllabus extends Model
{
    protected $table = 'course_syllabi';
    protected $fillable = [
        'course_id',
        'hours',
        'module',
        'title',
        'description_one',
        'description_two',
    ];
}
