<?php

namespace App\Domains\Events\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\User;
use App\Traits\Auditable;
use App\Domains\Events\Enums\EventRegistrationStatus;


class EventParticipant extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $table = 'events__participants';

    protected $guarded = [];

    protected $casts = [
        'registration_date' => 'datetime',
        'registration_status' => EventRegistrationStatus::class,
        'payment_required' => 'boolean',
        'extra_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function distance()
    {
        return $this->belongsTo(EventDistance::class, 'category_id');
    }

    public function result()
    {
        return $this->hasOne(EventResult::class, 'participant_id');
    }

    public function scopePending($query)
    {
        return $query->where('registration_status', EventRegistrationStatus::PENDING);
    }

    public function scopeConfirmed($query)
    {
        return $query->where('registration_status', EventRegistrationStatus::CONFIRMED);
    }

    public function scopeCancelled($query)
    {
        return $query->where('registration_status', EventRegistrationStatus::CANCELLED);
    }
}
