<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RelatedItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_type',
        'parent_id',
        'related_type',
        'related_id',
    ];

    public function parent() {
        return $this->morphTo();
    }

    public function related() {
        return $this->morphTo();
    }


}
