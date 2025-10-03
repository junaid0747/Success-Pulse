<?php

namespace App\Observers;

use App\Models\Setting;
use App\Traits\FileUpload;

class SettingObserver
{
    use FileUpload;
    public function saving(Setting $setting)
    {

        $nav_logo = request()->file('nav_logo');
        $footer_logo = request()->file('footer_logo');
        if ($nav_logo) {
            $meta = $this->uploadImage($nav_logo, 'logos');
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];
                $setting->nav_logo = $full_path;
            }
        }

        if ($footer_logo) {
            $meta = $this->uploadImage($footer_logo, 'logos');
            if (isset($meta['dirname'], $meta['basename'])) {
                $full_path = $meta['dirname'] . '/' . $meta['basename'];
                $setting->footer_logo = $full_path;
            }
        }
    }
    public function created(Setting $setting): void
    {
        //
    }

    /**
     * Handle the Setting "updated" event.
     */
    public function updated(Setting $setting): void
    {

    }

    /**
     * Handle the Setting "deleted" event.
     */
    public function deleted(Setting $setting): void
    {
        //
    }

    /**
     * Handle the Setting "restored" event.
     */
    public function restored(Setting $setting): void
    {
        //
    }

    /**
     * Handle the Setting "force deleted" event.
     */
    public function forceDeleted(Setting $setting): void
    {
        //
    }
}
