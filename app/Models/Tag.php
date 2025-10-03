<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['name'];

    public function modules()
    {
        return $this->morphToMany(Taggable::class, 'module');
    }
}
