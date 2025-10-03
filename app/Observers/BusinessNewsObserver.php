<?php

namespace App\Observers;

use App\Models\BusinessNews;
use App\Traits\FileUpload;

class BusinessNewsObserver
{
    use FileUpload;
    public function saving(BusinessNews $businessNews)
    {

        $image = request()->file('image');
        $document = request()->file('document');
        if ($image) {
            // Call the uploadImage method from the FileUpload trait
            $meta = $this->uploadImage($image, 'images'); // You can define your own directory
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];  // Get the relative file path
                $businessNews->image = $full_path;  // Save the relative path in the database
            }
        }
        if ($document) {
            // Call the uploaddocument method from the FileUpload trait
            $meta = $this->uploadImage($document, 'documents'); // You can define your own directory
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];  // Get the relative file path
                $businessNews->document = $full_path;  // Save the relative path in the database
            }
        }
    }
}
