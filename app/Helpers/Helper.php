<?php

namespace App\Helpers;


class Helper
{
    static public function convertTitleToSlug($str) {

        // Convert string to lowercase
        $str = strtolower($str);

        // Replace special characters
        // and spaces with hyphens
        $str = preg_replace('/[^a-z0-9]+/', '-', $str);

        // Trim hyphens from the beginning
        // and ending of String
        $str = trim($str, '-');

        return $str;
    }
}