<?php

namespace App\Models;

use App\Mail\VerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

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

    public function getPhotoUrlAttribute(): string|null
    {
        return $this->photo ? asset("storage/{$this->photo}") : null;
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
            'event__participants',
            'user_id',
            'event_id'
        )->withPivot('category_id', 'registration_date', 'registration_status');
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
}
