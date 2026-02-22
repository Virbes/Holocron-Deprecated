<?php

namespace App\Shared\Traits;

use Illuminate\Support\Str;

trait HasSlug
{
    public static function generateSlug(string $name, ?int $excludeId = null): string
    {
        $slug = Str::slug($name);
        $base = $slug;

        for ($i = 1; static::existSlug($slug, $excludeId); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }

    public static function existSlug(string $slug, ?int $excludeId = null): bool
    {
        return static::query()->where('slug', $slug)->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))->exists();
    }
}
