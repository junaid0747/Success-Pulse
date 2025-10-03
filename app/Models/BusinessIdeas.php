<?php

namespace App\Models;

use App\Traits\CommonRelations;
use App\Traits\HasCategoryAndSubcategory;
use App\Traits\HasRelatedItems;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;


class BusinessIdeas extends Model
{
    use HasFactory,HasRelatedItems,HasCategoryAndSubcategory,CommonRelations;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'content',
        'image',
        'category_id',
        'subcategory_id',
        'type',
        'region',
        'video_link',
        'views',
        'likes',
        'status',
        'published_at',
        'payment_type',
        'price',
        'document_name',
        'document',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    public function user(){
        return  $this->hasOne(User::class,'id','user_id');
    }

    public function category()
    {
        return $this->morphMany(ModuleCategorySubcategory::class, 'module');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function allLikes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    public function scopeSearch(Builder $query, $searchTerm)
    {
        return $query->where(function ($query) use ($searchTerm) {
            $query->where('title', 'LIKE', "%{$searchTerm}%")
                ->orWhere('status', 'LIKE', "%{$searchTerm}%")
                ->orWhere('views', 'LIKE', "%{$searchTerm}%")
                ->orWhere('likes', 'LIKE', "%{$searchTerm}%");
        });
    }

    public function relatedCourses()
    {
        return $this->morphToMany(Courses::class, 'parent', 'related_items', 'parent_id', 'related_id')
            ->where('related_type', Courses::class);
    }

}
