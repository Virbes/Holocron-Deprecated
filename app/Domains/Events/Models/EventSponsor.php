<?php

namespace App\Domains\Events\Models;

use Illuminate\Database\Eloquent\Model;

class EventSponsor extends Model
{
    protected $table = 'events__sponsors';
    protected $guarded = [];

    protected $appends = [
        'logo_url',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function getLogoUrlAttribute(): string|null
    {
        return $this->logo_path ? asset("storage/{$this->logo_path}") : null;
    }
}
