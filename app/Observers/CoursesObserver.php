<?php

namespace App\Observers;

use App\Models\Courses;
use App\Traits\FileUpload;

class CoursesObserver
{
    use FileUpload;
    public function saving(Courses $course)
    {

        $image = request()->file('image');
        if ($image) {
            // Call the uploadImage method from the FileUpload trait
            $meta = $this->uploadImage($image, 'courses'); // You can define your own directory
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];  // Get the relative file path
                $course->image = $full_path;  // Save the relative path in the database
            }
        }
    }
    public function created(Courses $courses): void
    {
        //
    }

    /**
     * Handle the Courses "updated" event.
     */
    public function updated(Courses $courses): void
    {
        //
    }

    /**
     * Handle the Courses "deleted" event.
     */
    public function deleted(Courses $courses): void
    {
        //
    }

    /**
     * Handle the Courses "restored" event.
     */
    public function restored(Courses $courses): void
    {
        //
    }

    /**
     * Handle the Courses "force deleted" event.
     */
    public function forceDeleted(Courses $courses): void
    {
        //
    }
}
