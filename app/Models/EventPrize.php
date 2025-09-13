<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventPrize extends Model
{
    protected $fillable = [
        'event_id',
        'category_id',
        'position',
        'prize_description',
        'monetary_value',
        'sort_order',
    ];

    protected $casts = [
        'monetary_value' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EventCategory::class, 'category_id');
    }

    public function getFormattedMonetaryValueAttribute(): string
    {
        return $this->monetary_value ? '$' . number_format($this->monetary_value, 0, ',', '.') : 'Sin valor monetario';
    }
}