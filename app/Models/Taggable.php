<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Taggable extends Model
{
    protected $fillable = ['tag_id', 'module_id', 'module_type', 'category_id', 'sub_category_id', 'type'];

    public function parent() {
        return $this->morphTo();
    }

    public function related() {
        return $this->morphTo();
    }
}
