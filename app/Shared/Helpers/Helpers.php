<?php

if (! function_exists('get_random_image')) {
    /**
     * Get a random image from Lorem Picsum: https://picsum.photos
     * @param int $width
     * @param int $height
     * @param bool $grayscale
     * @param int $blur: min 0, max 10
     * @return string
     */
    function get_lorem_picsum(
        int $width = 600,
        int $height = 400,
        bool $grayscale = false,
        int $blur = 0
    ): string {
        $url = 'https://picsum.photos/seed/' . uniqid() . "/$width/$height";

        $queryParams = [];

        if ($grayscale) {
            $queryParams[] = 'grayscale';
        }

        if ($blur > 0) {
            $queryParams[] = "blur=$blur";
        }

        return $url . (count($queryParams) > 0 ? '?' . implode('&', $queryParams) : '');
    }
}

if (! function_exists('get_random_avatar')) {
    /**
     * Get a random avatar from Pravatar: https://pravatar.cc
     * @param int $size
     * @return string
     */
    function get_random_avatar(int $size = 150): string
    {
        return "https://i.pravatar.cc/$size?u=" . uniqid();
    }
}
