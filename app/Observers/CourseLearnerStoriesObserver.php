<?php

namespace App\Observers;

use App\Models\CourseLearnerStories;
use App\Traits\FileUpload;

class CourseLearnerStoriesObserver
{
    use FileUpload;

    public function saving(CourseLearnerStories $courseLearnerStories)
    {

        $image = request()->file('image');
        if ($image) {
            // Call the uploadImage method from the FileUpload trait
            $meta = $this->uploadImage($image, 'images'); // You can define your own directory
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];  // Get the relative file path
                $courseLearnerStories->image = $full_path;  // Save the relative path in the database
            }
        }
    }
}
