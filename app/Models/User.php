<?php

namespace App\Models;

use App\Mail\VerifyEmail;
use App\Modules\Events\Models\Event;
use App\Modules\Events\Models\EventParticipant;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * The attributes that should be appended to the model.
     *
     * @var array<int, string>
     */
    protected $appends = ['fullname', 'photo_url'];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'email_verification_token',
    ];

    public const GENDER_MALE = 'male';

    public const GENDER_FEMALE = 'female';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getFullnameAttribute(): string
    {
        return "{$this->firstname} {$this->lastname}";
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return get_image_url_path($this->photo);
    }

    /**
     * Generate email verification token
     */
    public static function generateEmailVerificationToken(string $email): string
    {
        $token = Str::random(64);

        while (self::where('email_verification_token', $token)->exists()) {
            $token = Str::random(64);
        }

        $user = self::where('email', $email)->first();
        $user->update(['email_verification_token' => $token]);

        return $token;
    }

    /**
     * Mark email as verified
     */
    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),
            'email_verification_token' => null,
        ])->save();
    }

    public static function sendEmailVerification(User $user): void
    {
        // Generate verification token
        $token = self::generateEmailVerificationToken($user->email);

        // Send verification email
        Mail::to($user->email)->send(new VerifyEmail($user, $token));
    }

    /**
     * Get all events where the user is registered
     */
    public function registeredEvents()
    {
        return $this->belongsToMany(
            Event::class,
            'events__participants',
            'user_id',
            'event_id'
        )->withPivot('distance_id', 'registration_date', 'registration_status');
    }

    /**
     * Get all event participations
     */
    public function eventParticipations()
    {
        return $this->hasMany(EventParticipant::class);
    }

    /**
     * Check if user is registered for a specific event
     */
    public function isRegisteredForEvent(int $eventId): bool
    {
        return $this->eventParticipations()->where('event_id', $eventId)->exists();
    }

    /**
     * Get user's registration for a specific event
     */
    public function getEventRegistration(int $eventId)
    {
        return $this->eventParticipations()->where('event_id', $eventId)->first();
    }

    /**
     * Set the current role for the user session
     */
    public function setCurrentRole(string $roleName): bool
    {
        $switchableModes = ['superadmin', 'organizer', 'participant'];

        $canSwitch = $this->hasRole($roleName)
            || ($this->hasRole('superadmin') && in_array($roleName, $switchableModes, true));

        if (! $canSwitch) {
            return false;
        }

        $this->current_role = $roleName;

        return $this->save();
    }

    /**
     * Get the current active role
     */
    public function getCurrentRole(): ?string
    {
        return $this->current_role;
    }

    /**
     * Check if user has current role set
     */
    public function hasCurrentRole(): bool
    {
        return ! empty($this->current_role);
    }

    /**
     * Clear current role
     */
    public function clearCurrentRole(): bool
    {
        $this->current_role = null;

        return $this->save();
    }

    /**
     * Get user roles as array of role names
     */
    public function getRoleNames(): array
    {
        return $this->roles->pluck('name')->toArray();
    }

    /**
     * Check if user has multiple roles
     */
    public function hasMultipleRoles(): bool
    {
        return $this->roles->count() > 1;
    }

    /**
     * Get user activities
     */
    public function activities()
    {
        return $this->hasMany(UserActivity::class);
    }

    /**
     * Get last activity
     */
    public function lastActivity()
    {
        return $this->hasOne(UserActivity::class)->latest();
    }

    /**
     * Get last login
     */
    public function lastLogin()
    {
        return $this->hasOne(UserActivity::class)
            ->where('activity_type', UserActivity::TYPE_LOGIN)
            ->latest();
    }

    /**
     * Get user statistics
     */
    public function getStats()
    {
        return [
            'total_events' => $this->eventParticipations()->count(),
            'completed_events' => $this->eventParticipations()->where('completion_status', 'completed')->count(),
            'total_activities' => $this->activities()->count(),
            'last_activity' => $this->lastActivity()->first(),
            'last_login' => $this->lastLogin()->first(),
        ];
    }

    /**
     * Check if user is active (has activity in last 30 days)
     */
    public function isActive(): bool
    {
        $lastActivity = $this->lastActivity()->first();

        return $lastActivity && $lastActivity->created_at->diffInDays(now()) <= 30;
    }

    /**
     * Get user's upcoming events
     */
    public function upcomingEvents()
    {
        return $this->eventParticipations()
            ->whereHas('event', function ($query) {
                $query->where('event_date', '>', now());
            })
            ->with('event');
    }

    /**
     * Get user's completed events
     */
    public function completedEvents()
    {
        return $this->eventParticipations()
            ->where('completion_status', 'completed')
            ->with('event');
    }

    /*
    |--------------------------------------------------------------------------
    | Model Overrides
    |--------------------------------------------------------------------------
    |
    */
    protected static function newFactory()
    {
        return UserFactory::new();
    }
}
