<?php

namespace App\Traits;

use App\Models\RelatedItem;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

trait HasRelatedItems
{
    // Attach related model if not already related
    public function attachRelated($model): bool|RelatedItem
    {
        $exists = RelatedItem::where([
            'parent_type' => static::class,
            'parent_id' => $this->id,
            'related_type' => get_class($model),
            'related_id' => $model->id,
        ])->exists();

        if (!$exists) {
            return RelatedItem::create([
                'parent_type' => static::class,
                'parent_id' => $this->id,
                'related_type' => get_class($model),
                'related_id' => $model->id,
            ]);
        }

        return false;
    }
    // Related items where this model is the parent
    public function relatedItems(): MorphMany
    {
        return $this->morphMany(RelatedItem::class, 'parent');
    }

    // Related items where this model is the related model (reverse)
    public function relatedToItems(): MorphMany
    {
        return $this->morphMany(RelatedItem::class, 'related');
    }

    // Optional: Reverse mapping - who this model is related *to*
    public function relatesTo(): MorphToMany
    {
        return $this->morphToMany(
            self::class,
            'related',
            'related_items',
            'related_id',
            'parent_id'
        );
    }

    // Get actual related models (as a collection)
    public function getRelatedModelsAttribute(): Collection
    {
        return $this->relatedItems->map(function ($item) {
            return $item->related;
        })->filter();
    }

    // Optionally get by type
    public function getRelatedByType(string $modelClass): Collection
    {
        return $this->relatedItems->filter(function ($item) use ($modelClass) {
            return $item->related_type === $modelClass;
        })->map(function ($item) {
            return $item->related;
        })->filter();
    }

    // Optionally get by type
    public function getAllTypedRelatedItems(): array
    {
        $types = $this->relatedModelTypes();

        $related = [];

        foreach ($types as $key => $modelClass) {
            $related[$key] = $this->getRelatedByType($modelClass);
        }

        return $related;
    }

    // Define default related model types — can be overridden per model
    protected function relatedModelTypes(): array
    {
        return [
            'relatedCourses'         => \App\Models\Courses::class,
            'relatedSuccessStories'  => \App\Models\SuccessStories::class,
            'relatedBusinessIdeas'   => \App\Models\BusinessIdeas::class,
            'relatedBusinessNews'    => \App\Models\BusinessNews::class,
            'relatedBlogs'           => \App\Models\Blog::class,
            'relatedInterviews'      => \App\Models\Interview::class,
            'relatedResources'       => \App\Models\Resource::class,
            'relatedBook'       => \App\Models\Book::class,

        ];
    }

    public function getRelatedModelsByTags()
    {
        // Step 1: Get all tag IDs associated with this model
        $tagIds = DB::table('taggables')
            ->where('module_type', self::class)  // Ensure we filter by the parent model's type
            ->where('module_id', $this->id)    // Use the current model's ID
            ->pluck('tag_id');                  // Get the tag IDs associated with this model

        // Step 2: Find module IDs that share these tags, excluding the current model's type
        $relatedModuleData = DB::table('taggables')
            ->whereIn('tag_id', $tagIds)        // Get modules associated with these tags
            ->where('module_type', '!=', self::class)  // Exclude the current model
            ->select('module_id', 'module_type')  // Get both module_id and module_type
            ->get();

        $uniqueRelatedModuleData = $relatedModuleData->unique(function ($item) {
            return $item->module_id . '-' . $item->module_type; // Concatenate to create a unique key
        });


        // Step 3: Group related models by their type
        $groupedModels = [
            'relatedCourses' => collect(),
            'relatedSuccessStories' => collect(),
            'relatedBusinessIdeas' => collect(),
            'relatedBusinessNews' => collect(),
            'relatedBlogs' => collect(),
            'relatedInterviews' => collect(),
            'relatedResources' => collect(),
            'relatedBook' => collect(),
        ];

        // Step 4: Dynamically retrieve models and group them by type
        foreach ($uniqueRelatedModuleData as $relatedData) {
            $modelClass = $relatedData->module_type; // Retrieve the model class from module_type

            // Check if the class exists and then load the related model
            if (class_exists($modelClass)) {
                $relatedModel = $modelClass::find($relatedData->module_id);

                if ($relatedModel) { // <- ADD THIS CHECK
                    switch ($modelClass) {
                        case \App\Models\Courses::class:
                            $groupedModels['relatedCourses']->push($relatedModel);
                            break;
                        case \App\Models\SuccessStories::class:
                            $groupedModels['relatedSuccessStories']->push($relatedModel);
                            break;
                        case \App\Models\BusinessIdeas::class:
                            $groupedModels['relatedBusinessIdeas']->push($relatedModel);
                            break;
                        case \App\Models\BusinessNews::class:
                            $groupedModels['relatedBusinessNews']->push($relatedModel);
                            break;
                        case \App\Models\Blog::class:
                            $groupedModels['relatedBlogs']->push($relatedModel);
                            break;
                        case \App\Models\Interview::class:
                            $groupedModels['relatedInterviews']->push($relatedModel);
                            break;
                        case \App\Models\Resource::class:
                            $groupedModels['relatedResources']->push($relatedModel);
                            break;
                        case \App\Models\Book::class:
                            $groupedModels['relatedBook']->push($relatedModel);
                            break;
                    }
                }
            }

        }

        return $groupedModels; // Return the grouped related models
    }

    public function getAllMergedRelatedItems(): \Illuminate\Support\Collection
    {
        $typedRelated = collect($this->getAllTypedRelatedItems())->flatten(1); // array of collections → flatten to single level
        $tagged = collect($this->getRelatedModelsByTags())->flatten(1);

        // Merge and remove duplicates by `id` and `class` (in case same ID exists in two types)
        $merged = $typedRelated
            ->merge($tagged)
            ->filter() // Remove any nulls
            ->unique(function ($item) {
                return get_class($item) . '-' . $item->id; // Ensure uniqueness across model types
            })
            ->values(); // Reindex collection

        return $merged;
    }

    public function getGroupedMergedRelatedItems(): array
    {
        $typed = $this->getAllTypedRelatedItems();
        $tagged = $this->getRelatedModelsByTags();

        $grouped = [];

        foreach ($this->relatedModelTypes() as $key => $class) {
            $typedItems = ($typed[$key] ?? collect())->take(2);
            $taggedItems = ($tagged[$key] ?? collect())->take(2);

            $grouped[$key] = $typedItems
                ->merge($taggedItems)
                ->filter()
                ->unique(fn($item) => get_class($item) . '-' . $item->slug)
                ->values();
        }

        return $grouped;
    }
}
