<?php

if (!function_exists('linkify')) {
    function linkify($text)
    {
        // Deteksi URL dengan http/https
        $text = preg_replace(
            '~(https?://[^\s]+)~',
            '<a href="$1" target="_blank" rel="noopener noreferrer">$1</a>',
            $text
        );

        // Deteksi URL dengan www
        $text = preg_replace(
            '~\b(www\.[^\s]+)~',
            '<a href="http://$1" target="_blank" rel="noopener noreferrer">$1</a>',
            $text
        );

        return $text;
    }
}
