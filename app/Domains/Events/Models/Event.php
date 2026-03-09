<?php

namespace App\Domains\Events\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Domains\Events\Enums\EventModality;
use App\Domains\Events\Enums\EventCompletionStatus;

use App\Models\User;
use App\Traits\HasSlug;
use App\Traits\Auditable;
use App\Domains\Events\Traits\Scopes\EventScope;

use Database\Factories\EventFactory;

class Event extends Model
{
    use HasFactory, SoftDeletes, Auditable, EventScope, HasSlug;

    protected $table = 'events';
    protected $guarded = [];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'start_time' => 'datetime:H:i',
        'price' => 'decimal:2',
        'extra_data' => 'array',
        'completion_checks' => 'array',
        'modality' => EventModality::class,
        'completion_status' => EventCompletionStatus::class,
    ];

    protected $appends = [
        'image_url',
    ];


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
            'events__participants',
            'event_id',
            'user_id'
        )->withPivot([
            'category_id',
            'registration_date',
            'registration_status',
            'payment_required',
            'extra_data'
        ]);
    }

    public function eventParticipants()
    {
        return $this->hasMany(EventParticipant::class);
    }

    public function sponsors()
    {
        return $this->hasMany(EventSponsor::class);
    }

    public function routes()
    {
        return $this->hasMany(EventRoute::class);
    }

    public function prizes()
    {
        return $this->hasMany(EventPrize::class);
    }

    public function files()
    {
        return $this->hasMany(EventFile::class);
    }

    public function results()
    {
        return $this->hasMany(EventResult::class);
    }

    public function getFilesByType(string $type): mixed
    {
        return $this->files()->where('file_type', $type)->where('is_active', true)->get();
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

    public function getUserRegistration(int $userId): mixed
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

    public static function generateEventId(string $name, \DateTime $date): string
    {
        // Extraer iniciales del nombre del evento
        $words = explode(' ', $name);
        $initials = '';

        foreach ($words as $word) {
            if (strlen($word) > 0) {
                $initials .= strtoupper(substr($word, 0, 1));
            }
        }

        // Si no hay iniciales, usar las primeras 3 letras del primer palabra
        if (empty($initials)) {
            $initials = strtoupper(substr($words[0] ?? 'EVT', 0, 3));
        }

        // Formatear fecha
        $day = $date->format('d');
        $month = $date->format('m');
        $year = $date->format('Y');

        $eventId = "{$initials}{$day}-{$month}-{$year}";

        // Verificar unicidad
        $count = 1;
        $originalId = $eventId;

        while (self::where('event_id', $eventId)->exists()) {
            $eventId = "{$originalId}-{$count}";
            $count++;
        }

        return $eventId;
    }

    public function updateCompletionStatus(): void
    {
        $checks = [
            'general_info' => $this->hasRequiredGeneralInfo(),
            'files' => $this->hasRequiredFiles(),
            'description' => !empty($this->detailed_description),
            'prize_description' => !empty($this->prize_description),
            'sponsors' => $this->sponsors()->exists(),
            'categories' => $this->eventCategories()->exists(),
            'routes' => $this->routes()->exists(),
        ];

        $this->completion_checks = $checks;

        $allCompleted = !in_array(false, $checks, true);

        if ($allCompleted) {
            $this->completion_status = EventCompletionStatus::READY_TO_PUBLISH;
        } else {
            $this->completion_status = EventCompletionStatus::DRAFT;
        }

        $this->save();
    }

    public function hasRequiredGeneralInfo(): bool
    {
        return !empty($this->name) &&
            !empty($this->location) &&
            !empty($this->start_date) &&
            !empty($this->price) &&
            !empty($this->race_type);
    }

    public function hasRequiredFiles(): bool
    {
        return $this->files()->where('file_type', 'logo')->exists() &&
            $this->files()->where('file_type', 'convocatoria')->exists();
    }

    public function getCompletionPercentage(): int
    {
        if (!$this->completion_checks) return 0;

        $totalChecks = count($this->completion_checks);
        $completedChecks = count(array_filter($this->completion_checks));

        return $totalChecks > 0 ? round(($completedChecks / $totalChecks) * 100) : 0;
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

    public function scopeCompleted($query)
    {
        return $query->where('end_date', '<', now())
            ->where('completion_status', EventCompletionStatus::PUBLISHED);
    }

    public function scopeWithResults($query)
    {
        return $query->whereHas('results');
    }

    public function isCompleted(): bool
    {
        return $this->end_date && $this->end_date->isPast() &&
            $this->completion_status === EventCompletionStatus::PUBLISHED;
    }

    public function hasResults(): bool
    {
        return $this->results()->exists();
    }

    public function getResultsByCategory()
    {
        return $this->results()
            ->with(['participant.user', 'category'])
            ->final()
            ->finished()
            ->get()
            ->groupBy('category_id');
    }

    public function getOverallResults()
    {
        return $this->results()
            ->with(['participant.user', 'category'])
            ->final()
            ->finished()
            ->ordered()
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Model Overrides
    |--------------------------------------------------------------------------
    |
    */
    protected static function newFactory()
    {
        return EventFactory::new();
    }
}
