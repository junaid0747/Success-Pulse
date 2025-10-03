<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseFaqs extends Model
{
    protected $fillable =[
        'course_id',
        'question',
        'answer',
    ];
}
