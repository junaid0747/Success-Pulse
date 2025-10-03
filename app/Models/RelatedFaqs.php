<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelatedFaqs extends Model
{
    protected $table = 'related_faqs';
    protected $fillable = ['module_id','question', 'answer', 'type', 'slug'];

}
