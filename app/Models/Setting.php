<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'main_heading_one',
        'main_heading_two',
        'main_description',
        'industries_heading_one',
        'industries_heading_two',
        'industries_description',
        'our_community_heading_one',
        'our_community_heading_two',
        'our_community_description',
    ];
}
