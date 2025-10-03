<?php

namespace App\Observers;

use App\Models\CourseCertifications;
use App\Traits\FileUpload;

class CourseCertificationsObserver
{
    use FileUpload;

    public function saving(CourseCertifications $courseCertifications)
    {

        $image = request()->file('image');
        if ($image) {
            // Call the uploadImage method from the FileUpload trait
            $meta = $this->uploadImage($image, 'images'); // You can define your own directory
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];  // Get the relative file path
                $courseCertifications->image = $full_path;  // Save the relative path in the database
            }
        }
        $file = request()->file('file');
        if ($file) {
            // Call the uploadImage method from the FileUpload trait
            $meta = $this->uploadImage($file, 'files'); // You can define your own directory
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];  // Get the relative file path
                $courseCertifications->file = $full_path;  // Save the relative path in the database
            }
        }
    }
}
