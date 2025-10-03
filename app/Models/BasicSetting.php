<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BasicSetting extends Model
{
    protected $fillable = [
        'nav_logo',
        'footer_logo',
        'nav_logo_alt',
        'footer_logo_alt',
        'contact',
        'email',
        'location',
    ];
}
