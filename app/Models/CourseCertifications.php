<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseCertifications extends Model
{
    protected $fillable = [
        'course_id',
        'image',
        'image_alt',
        'file',
        'title',
        'description_one',
        'description_two',
    ];
}
