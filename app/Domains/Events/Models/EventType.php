<?php

namespace App\Domains\Events\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Traits\HasSlug;
use App\Traits\Auditable;
use App\Traits\Scopes\ActiveScope;

class EventType extends Model
{
    use HasFactory, SoftDeletes, Auditable, ActiveScope, HasSlug;

    protected $table = 'events__types';
    protected $guarded = [];

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
