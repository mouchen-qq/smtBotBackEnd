<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

if (!function_exists('formatDate')) {
    function formatDate($dateString)
    {
        $locale = app()->getLocale();
        Carbon::setLocale($locale);

        $date = Carbon::parse($dateString);

        return $date->translatedFormat('d F - H:i');
    }
}

if (!function_exists('log_data')) {
    function log_data($data, $level = 'info', $context = [])
    {
        if (is_array($data) || is_object($data)) {
            $data = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        }

        Log::{$level}($data, $context);
    }
}
if (!function_exists('truncateDescription')) {
    function truncateDescription($text, $length = 50)
    {
        if (strlen($text) > $length) {
            return Str::limit(strip_tags($text), $length);
        }
        return $text;
    }
 
}