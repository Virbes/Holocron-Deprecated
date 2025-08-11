<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\Auditable;
use App\Traits\Scopes\ActiveScope;

class EventType extends Model
{
    use HasFactory, SoftDeletes, Auditable, ActiveScope;
    
    protected $table = 'event__types';

    protected $guarded = [];

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
