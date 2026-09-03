<?php

namespace App\Modules\Events\Models;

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

    public function distance()
    {
        return $this->belongsTo(EventDistance::class, 'distance_id');
    }
}