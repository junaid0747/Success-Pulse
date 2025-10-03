<?php

namespace App\Observers;

use App\Models\AboutUs;
use App\Traits\FileUpload;

class AboutUsObserver
{
    use FileUpload;
    public function saving(AboutUs $aboutUs)
    {

        $image = request()->file('image');
        if ($image) {
            // Call the uploadImage method from the FileUpload trait
            $meta = $this->uploadImage($image, 'images'); // You can define your own directory
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];  // Get the relative file path
                $aboutUs->image = $full_path;  // Save the relative path in the database
            }
        }
    }
}
