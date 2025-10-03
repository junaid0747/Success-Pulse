<?php

namespace App\Observers;

use App\Models\Blog;
use App\Traits\FileUpload;

class BlogObserver
{
    use FileUpload;
    public function saving(Blog $blog)
    {

        $image = request()->file('image');
        $content_image_one = request()->file('content_image_one');
        $content_image_two = request()->file('content_image_two');
        if ($image) {
            // Call the uploadImage method from the FileUpload trait
            $meta = $this->uploadImage($image, 'images'); // You can define your own directory
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];  // Get the relative file path
                $blog->image = $full_path;  // Save the relative path in the database
            }
        }
        if ($content_image_one) {
            // Call the uploadImage method from the FileUpload trait
            $meta = $this->uploadImage($content_image_one, 'images'); // You can define your own directory
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];  // Get the relative file path
                $blog->content_image_one = $full_path;  // Save the relative path in the database
            }
        }
        if ($content_image_two) {
            // Call the uploadImage method from the FileUpload trait
            $meta = $this->uploadImage($content_image_two, 'images'); // You can define your own directory
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];  // Get the relative file path
                $blog->content_image_two = $full_path;  // Save the relative path in the database
            }
        }
    }
    public function created(Blog $blog): void
    {
        //
    }

    /**
     * Handle the Blog "updated" event.
     */
    public function updated(Blog $blog): void
    {
        //
    }

    /**
     * Handle the Blog "deleted" event.
     */
    public function deleted(Blog $blog): void
    {
        //
    }

    /**
     * Handle the Blog "restored" event.
     */
    public function restored(Blog $blog): void
    {
        //
    }

    /**
     * Handle the Blog "force deleted" event.
     */
    public function forceDeleted(Blog $blog): void
    {
        //
    }
}
