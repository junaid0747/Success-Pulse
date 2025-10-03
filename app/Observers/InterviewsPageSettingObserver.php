<?php

namespace App\Observers;

use App\Models\InterviewsPageSetting;
use App\Traits\FileUpload;

class InterviewsPageSettingObserver
{
    use FileUpload;
    public function saving(InterviewsPageSetting $InterviewsPageSetting)
    {

        $image = request()->file('image');
        if ($image) {
            $meta = $this->uploadImage($image, 'images');
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];
                $InterviewsPageSetting->image = $full_path;
            }
        }
    }
}
