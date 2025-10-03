<?php

namespace App\Services;

use App\Models\Tag;
use Illuminate\Support\Facades\DB;

class TagService
{
    /**
     * Attach tags to a given model.
     *
     * @param mixed $module Instance of Interview, Blog, etc.
     * @param array $tags List of tag names
     * @param string $type (e.g., Interview, Blog, BusinessIdea)
     */
    public function storeTags($module, array $tags, string $type)
{
    $tagIds = [];

    foreach ($tags as $tagName) {
        $tag = Tag::firstOrCreate(['name' => $tagName]);
        $tagIds[] = $tag->id;
    }

    // Get existing tag IDs for this module
    $existingTagIds = DB::table('taggables')
        ->where('module_id', $module->id)
        ->where('module_type', get_class($module))
        ->pluck('tag_id')
        ->toArray();

    $newTags = array_diff($tagIds, $existingTagIds); // Only insert new tags

    $data = [];
    foreach ($newTags as $tagId) {
        $data[] = [
            'module_id' => $module->id,
            'module_type' => get_class($module), // Store polymorphic type
            'tag_id' => $tagId,
            'type' => $type,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    if (!empty($data)) {
        DB::table('taggables')->insert($data); // Insert only new records
    }

    // Remove tags that are no longer associated
    $tagsToDelete = array_diff($existingTagIds, $tagIds);
    DB::table('taggables')
        ->where('module_id', $module->id)
        ->where('module_type', get_class($module))
        ->whereIn('tag_id', $tagsToDelete)
        ->delete();
}



}
