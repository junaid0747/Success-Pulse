<?php

namespace App\Observers;

use App\Models\BasicSetting;
use App\Traits\FileUpload;

class BasicSettingObserver
{
    use FileUpload;
    public function saving(BasicSetting $basicSetting)
    {

        $nav_logo = request()->file('nav_logo');
        $footer_logo = request()->file('footer_logo');
        if ($nav_logo) {
            $meta = $this->uploadImage($nav_logo, 'logos');
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];
                $basicSetting->nav_logo = $full_path;
            }
        }

        if ($footer_logo) {
            $meta = $this->uploadImage($footer_logo, 'logos');
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];
                $basicSetting->footer_logo = $full_path;
            }
        }
    }
}
