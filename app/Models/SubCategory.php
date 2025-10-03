<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    protected $table = 'sub_categories';
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'type',
        'description',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function interviews()
    {
        return $this->hasMany(ModuleCategorySubcategory::class, 'subcategory_id')->where('type', 'Interview');
    }

    public function courses()
    {
        return $this->hasMany(Courses::class, 'subcategory_id');
    }

}
