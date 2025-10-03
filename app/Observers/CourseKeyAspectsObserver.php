<?php

namespace App\Observers;

use App\Models\CourseKeyAspects;
use App\Traits\FileUpload;

class CourseKeyAspectsObserver
{
    use FileUpload;

    public function saving(CourseKeyAspects $courseKeyAspects)
    {

        $logo = request()->file('logo');
        if ($logo) {
            // Call the uploadImage method from the FileUpload trait
            $meta = $this->uploadImage($logo, 'logos'); // You can define your own directory
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];  // Get the relative file path
                $courseKeyAspects->logo = $full_path;  // Save the relative path in the database
            }
        }
    }
}
