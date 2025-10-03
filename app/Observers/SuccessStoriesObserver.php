<?php

namespace App\Observers;

use App\Models\SuccessStories;
use App\Traits\FileUpload;

class SuccessStoriesObserver
{
    use FileUpload;
    public function saving(SuccessStories $successStories)
    {

        $image = request()->file('image');
        if ($image) {
            // Call the uploadImage method from the FileUpload trait
            $meta = $this->uploadImage($image, 'images'); // You can define your own directory
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];  // Get the relative file path
                $successStories->image = $full_path;  // Save the relative path in the database
            }
        }
        $videoThumbnail = request()->file('video_thumbnail');
        if ($videoThumbnail) {
            // Call the uploadImage method from the FileUpload trait
            $meta = $this->uploadImage($videoThumbnail, 'images'); // You can define your own directory
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];  // Get the relative file path
                $successStories->video_thumbnail = $full_path;  // Save the relative path in the database
            }
        }
    }
}
