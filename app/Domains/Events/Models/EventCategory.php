<?php

namespace App\Domains\Events\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Traits\Auditable;
use App\Traits\Scopes\ActiveScope;

class EventCategory extends Model
{
    use HasFactory, SoftDeletes, Auditable, ActiveScope;

    protected $table = 'events__categories';

    protected $guarded = [];

    protected $casts = [
        'extra_data' => 'array',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
