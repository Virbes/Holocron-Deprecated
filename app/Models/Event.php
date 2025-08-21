<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\Auditable;
use App\Traits\Scopes\EventScope;

class Event extends Model
{
    use HasFactory, SoftDeletes, Auditable, EventScope;

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'extra_data' => 'array',
    ];

    protected $appends = [
        'image_url',
    ];

    protected $guarded = [];

    public function eventType()
    {
        return $this->belongsTo(EventType::class);
    }

    public function eventCategories()
    {
        return $this->hasMany(EventCategory::class);
    }

    public function participants()
    {
        return $this->belongsToMany(
            User::class,
            'event__participants',
            'event_id',
            'user_id'
        )->withPivot('category_id');
    }

    public function eventParticipants()
    {
        return $this->hasMany(EventParticipant::class);
    }

    public function getImageUrlAttribute(): string | null
    {
        if ($this->image && str_starts_with($this->image, 'http')) {
            return $this->image;
        }

        return $this->image ? asset("storage/{$this->image}") : null;
    }

    public function isUserRegistered(int $userId): bool
    {
        return $this->eventParticipants()->where('user_id', $userId)->exists();
    }

    public function getUserRegistration(int $userId)
    {
        return $this->eventParticipants()->where('user_id', $userId)->first();
    }

    public function getAvailableSpots(): int
    {
        if (!$this->max_participants) {
            return -1; // Sin límite
        }

        $registeredCount = $this->eventParticipants()->count();
        return max(0, $this->max_participants - $registeredCount);
    }

    public function isRegistrationOpen(): bool
    {
        // Verificar si la fecha límite de registro ha pasado
        if (isset($this->extra_data['registration_deadline'])) {
            $deadline = \Carbon\Carbon::parse($this->extra_data['registration_deadline']);
            if (now()->isAfter($deadline)) {
                return false;
            }
        }

        // Verificar si hay cupos disponibles
        if ($this->max_participants) {
            return $this->getAvailableSpots() > 0;
        }

        return true;
    }

    public static function generateSlug(string $name): string
    {
        $count = 0;
        $slug = Str::slug($name);

        while (self::where('slug', $slug)->exists()) {
            $slug = Str::slug("{$name}-{$count}");
            $count++;
        }

        return $slug;
    }

    public function scopeFilter($query, $request)
    {
        $filters = $request->only([
            'search'
        ]);

        return
            $query->when($filters['search'] ?? null, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
    }
}
