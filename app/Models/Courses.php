<?php

namespace App\Models;

use App\Traits\CommonRelations;
use App\Traits\HasCategoryAndSubcategory;
use App\Traits\HasRelatedItems;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;


class Courses extends Model
{
    use HasFactory, HasRelatedItems,HasCategoryAndSubcategory,CommonRelations;
    protected $fillable = [
        'tag',
        'image',
        'image_alt',
        'category_id',
        'subcategory_id',
        'region',
        'type',
        'status',
        'heading',
        'short_description',
        'course_price',
        'course_discount_price',
        'course_include',
        'duration',
        'study',
        'requirements',
        'certificate',
        'enrolled',
        'rating',
        'redirect_url',
        'slug',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    public function category()
    {
        return $this->morphMany(ModuleCategorySubcategory::class, 'module');
    }

    public function courseSyllabus(){
        return $this->hasMany(CourseSyllabus::class,'course_id','id');
    }
    public function courseKeyAspects(){
        return $this->hasMany(CourseKeyAspects::class,'course_id','id');
    }
    public function courseCertifications(){
        return $this->hasMany(CourseCertifications::class,'course_id','id');
    }
    public function courseLearnerStories(){
        return $this->hasMany(CourseLearnerStories::class,'course_id','id');
    }
    public function courseFAQs(){
        return $this->hasMany(CourseFaqs::class,'course_id','id');
    }

    public function courseKeyConcepts(){
        return $this->hasMany(CourseKeyConcepts::class,'course_id','id');
    }

    public function scopeSearch(Builder $query, $searchTerm)
    {
        return $query->where(function ($query) use ($searchTerm) {
            $query->where('tag', 'LIKE', "%{$searchTerm}%")
                ->orWhere('heading', 'LIKE', "%{$searchTerm}%")
                ->orWhere('enrolled', 'LIKE', "%{$searchTerm}%")
                ->orWhere('rating', 'LIKE', "%{$searchTerm}%");
        });
    }
}
