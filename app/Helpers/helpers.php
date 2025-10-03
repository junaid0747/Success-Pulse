<?php

use Carbon\Carbon;

if (!function_exists('formatDate')) {
    function formatDate($date)
    {
        return Carbon::parse($date)->format('jS F Y'); // 24th February 2020
    }
}


if (!function_exists('getYouTubeID')) {
    function getYouTubeID($url) {
        preg_match("/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/|shorts\/|user\/.+\/))([^&?\n]+)/", $url, $matches);
        return $matches[1] ?? null;
    }
}
