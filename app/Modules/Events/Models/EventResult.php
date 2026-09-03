<?php

namespace App\Modules\Events\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\User;
use App\Concerns\Auditable;

class EventResult extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $table = 'events__results';
    protected $guarded = [];

    protected $casts = [
        'finish_time' => 'datetime:H:i:s',
        'net_time' => 'datetime:H:i:s',
        'gun_time' => 'datetime:H:i:s',
        'pace_per_km' => 'decimal:2',
        'did_not_finish' => 'boolean',
        'disqualified' => 'boolean',
        'is_final' => 'boolean',
        'split_times' => 'array',
        'recorded_at' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function participant()
    {
        return $this->belongsTo(EventParticipant::class, 'participant_id');
    }

    public function distance()
    {
        return $this->belongsTo(EventDistance::class);
    }

    public function user()
    {
        return $this->hasOneThrough(
            User::class,
            EventParticipant::class,
            'id',
            'id',
            'participant_id',
            'user_id'
        );
    }

    public function scopeFinal($query)
    {
        return $query->where('is_final', true);
    }

    public function scopeFinished($query)
    {
        return $query->where('did_not_finish', false)
                    ->where('disqualified', false);
    }

    public function scopeByDistance($query, $distanceId)
    {
        return $query->where('distance_id', $distanceId);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('overall_position')
                    ->orderBy('position');
    }

    public function getFormattedTimeAttribute(): string
    {
        if ($this->did_not_finish) {
            return 'DNF';
        }
        
        if ($this->disqualified) {
            return 'DQ';
        }

        return $this->net_time ? $this->net_time->format('H:i:s') : '--:--:--';
    }

    public function getFormattedPaceAttribute(): string
    {
        if (!$this->pace_per_km) {
            return '--:--';
        }

        $minutes = floor((float) $this->pace_per_km);
        $seconds = round(((float) $this->pace_per_km - $minutes) * 60);
        
        return sprintf('%02d:%02d', $minutes, $seconds);
    }

    public function getStatusAttribute(): string
    {
        if ($this->did_not_finish) {
            return 'No terminó';
        }
        
        if ($this->disqualified) {
            return 'Descalificado';
        }

        return 'Terminó';
    }

    public function getStatusColorAttribute(): string
    {
        if ($this->did_not_finish) {
            return 'text-red-600';
        }
        
        if ($this->disqualified) {
            return 'text-orange-600';
        }

        return 'text-green-600';
    }

    protected static function newFactory()
    {
        return \Database\Factories\EventResultFactory::new();
    }
}
