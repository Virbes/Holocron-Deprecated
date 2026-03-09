<?php

namespace App\Domains\Events\Models;

use Illuminate\Database\Eloquent\Model;


class EventPrize extends Model
{
    protected $table = 'events__prizes';
    protected $guarded = [];

    protected $casts = [
        'monetary_value' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function category()
    {
        return $this->belongsTo(EventCategory::class, 'category_id');
    }

    public function getFormattedMonetaryValueAttribute(): string
    {
        return $this->monetary_value ? '$' . number_format($this->monetary_value, 0, ',', '.') : 'Sin valor monetario';
    }
}