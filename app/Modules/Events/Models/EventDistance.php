<?php

namespace App\Modules\Events\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Concerns\Auditable;
use App\Concerns\ActiveScope;

class EventDistance extends Model
{
    use HasFactory, SoftDeletes, Auditable, ActiveScope;

    protected $table = 'events__distances';

    protected $guarded = [];

    protected $casts = [
        'extra_data' => 'array',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
