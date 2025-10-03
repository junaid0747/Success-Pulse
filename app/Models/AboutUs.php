<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    protected $fillable = [
        'image',
        'about_us',
        'mission_vision',
        'mission_one',
        'mission_two',
        'mission_three',
        'video_link',
    ];
}
