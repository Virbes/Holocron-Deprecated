<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventRoute extends Model
{
    protected $guarded = [];

    protected $appends = [
        'image_url',
        'formatted_distance',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'distance' => 'decimal:2',
        'gps_coordinates' => 'array',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/' . $this->image_path) : null;
    }

    public function getFormattedDistanceAttribute(): string
    {
        return $this->distance ? $this->distance . ' km' : 'Sin especificar';
    }
}