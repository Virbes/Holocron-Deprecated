<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'activity_type',
        'description',
        'ip_address',
        'user_agent',
        'metadata',
        'created_at'
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime'
    ];

    // Tipos de actividad
    const TYPE_LOGIN = 'login';
    const TYPE_LOGOUT = 'logout';
    const TYPE_EVENT_REGISTRATION = 'event_registration';
    const TYPE_EVENT_CANCELLATION = 'event_cancellation';
    const TYPE_PROFILE_UPDATE = 'profile_update';
    const TYPE_PASSWORD_CHANGE = 'password_change';
    const TYPE_EMAIL_VERIFICATION = 'email_verification';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope para filtrar por tipo de actividad
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('activity_type', $type);
    }

    /**
     * Scope para obtener actividades recientes
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Obtener la última actividad del usuario
     */
    public static function getLastActivity($userId)
    {
        return static::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->first();
    }

    /**
     * Obtener el último login del usuario
     */
    public static function getLastLogin($userId)
    {
        return static::where('user_id', $userId)
            ->where('activity_type', self::TYPE_LOGIN)
            ->orderBy('created_at', 'desc')
            ->first();
    }

    /**
     * Registrar una nueva actividad
     */
    public static function log($userId, $type, $description = null, $metadata = [])
    {
        return static::create([
            'user_id' => $userId,
            'activity_type' => $type,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'metadata' => $metadata
        ]);
    }
}
