<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseLearnerStories extends Model
{
    protected $fillable = [
        'course_id',
        'image',
        'image_alt',
        'name',
        'designation',
        'comment',
    ];
}
