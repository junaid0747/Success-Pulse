<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\SchemaOrg\Course;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function subcategory()
    {
        return $this->hasMany(Subcategory::class);
    }

    public function interviews()
    {
        return $this->hasManyThrough(
            Interview::class,
            ModuleCategorySubcategory::class,
            'category_id',  // Foreign key in pivot table
            'id',           // Foreign key in interviews table
            'id',           // Local key in categories table
            'module_id'     // Foreign key in pivot table
        )->where('module_category_subcategory_pivot.type', 'Interview');
    }

    // Define relationship with Blog
    public function blogs()
    {
        return $this->hasMany(Blog::class, 'category');
    }

    public function courses()
    {
        return $this->hasMany(Courses::class, 'category_id');
    }
}
