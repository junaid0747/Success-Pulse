<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumSupport extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'issue_title',
        'issue_detail',
    ];
}
