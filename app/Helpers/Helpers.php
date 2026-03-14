<?php

if (! function_exists('get_lorem_picsum')) {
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

if (! function_exists('get_image_url_path')) {
    /**
     * Gets the full URL of an image
     * 
     * @param string|null $image
     * @return string|null Full URL of the image
     */
    function get_image_url_path(?string $image): string|null
    {
        if (! $image) {
            return null;
        }

        if (str_starts_with($image, 'http')) {
            return $image;
        }

        return asset("storage/{$image}");
    }
}

if (! function_exists('random_element')) {
    /**
     * Returns a random element from an array.
     * 
     * @param array $array The array to get a random element from.
     * @return mixed The random element.
     */
    function random_element(array $array): mixed
    {
        return $array[array_rand($array)];
    }
}