<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModuleCategorySubcategory extends Model
{
    use HasFactory;

    protected $table = 'module_category_subcategory_pivot';
    protected $fillable = ['module_id', 'module_type', 'category_id', 'sub_category_id', 'type'];

    public function module()
    {
        return $this->morphTo();
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class, 'sub_category_id');
    }
}
