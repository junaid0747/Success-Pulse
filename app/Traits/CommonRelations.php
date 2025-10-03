<?php

// app/Traits/CommonRelations.php

namespace App\Traits;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Courses;
use App\Models\RelatedFaqs;
use App\Models\SuccessStories;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait CommonRelations
{

    public function tags()
    {
        return $this->morphToMany(Tag::class, 'module', 'taggables');
    }

    public function relatedCourses()
    {
        return $this->morphToMany(Courses::class, 'parent', 'related_items', 'parent_id', 'related_id')
            ->where('related_type', Courses::class);
    }

    public function relatedSuccessStories()
    {
        return $this->morphToMany(SuccessStories::class, 'parent', 'related_items', 'parent_id', 'related_id')
            ->where('related_type', SuccessStories::class);
    }

    public function relatedBlogs()
    {
        return $this->morphToMany(Blog::class, 'parent', 'related_items', 'parent_id', 'related_id')
            ->where('related_type', Blog::class);
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(RelatedFaqs::class, 'module_id', 'id');

    }

}
