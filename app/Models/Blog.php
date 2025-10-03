<?php

namespace App\Models;

use App\Traits\CommonRelations;
use App\Traits\HasCategoryAndSubcategory;
use App\Traits\HasRelatedItems;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;


class Blog extends Model
{
    use HasFactory, HasRelatedItems,HasCategoryAndSubcategory,CommonRelations;

    protected $table = 'blogs';

    protected $fillable = [
        'user_id',
        'image',
        'image_alt',
        'category_id',
        'subcategory_id',
        'title',
        'slug',
        'status',
        'type',
        'region',
        'published_at',
        'short_content',
       'content_one',
       'content_two',
       'content_image_one',
       'content_image_two',
       'content_image_one_alt',
       'content_image_two_alt',
       'meta_title',
       'meta_description',
       'meta_keywords',
    ];


    public function category()
    {
        return $this->morphMany(ModuleCategorySubcategory::class, 'module');
    }

    public function user(){
        return  $this->hasOne(User::class,'id','user_id');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function allLikes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }


    public function scopeTrending($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days)) // Past 7 days only
                     ->orderBy('likes', 'desc') // Sort by likes
                     ->limit(3); // Only one record
    }

    public function scopeSearch(Builder $query, $searchTerm)
    {
        return $query->where(function ($query) use ($searchTerm) {
            $query->where('title', 'LIKE', "%{$searchTerm}%")
                ->orWhere('status', 'LIKE', "%{$searchTerm}%")
                ->orWhere('views', 'LIKE', "%{$searchTerm}%")
                ->orWhere('likes', 'LIKE', "%{$searchTerm}%")
                ->orWhere('likes', 'LIKE', "%{$searchTerm}%");
        });
    }

    public function relatedCourses()
    {
        return $this->morphToMany(Courses::class, 'parent', 'related_items', 'parent_id', 'related_id')
            ->where('related_type', Courses::class);
    }

}
