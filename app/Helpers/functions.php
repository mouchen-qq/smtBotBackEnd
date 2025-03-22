<?php

if (!function_exists('formatDate')) {
    function formatDate($dateString)
    {
        $date = new DateTime($dateString);
        return $date->format('d F \a\t H:i');
    }
}