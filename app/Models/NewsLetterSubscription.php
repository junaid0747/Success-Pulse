<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsLetterSubscription extends Model
{
    protected $fillable = [
        'name',
        'email',
    ];
}
