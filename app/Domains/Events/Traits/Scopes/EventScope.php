<?php

namespace App\Domains\Events\Traits\Scopes;

use App\Domains\Events\Enums\EventStatus;

trait EventScope
{
    public function scopeActive($query)
    {
        return $query->where('status', EventStatus::ACTIVE);
    }

    public function scopePaused($query)
    {
        return $query->where('status', EventStatus::PAUSED);
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', EventStatus::CANCELLED);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', EventStatus::COMPLETED);
    }

    public function scopeStatus($query, EventStatus $status)
    {
        return $query->where('status', $status);
    }
}
