<?php

namespace App\Modules\Events\Models;

use Illuminate\Database\Eloquent\Model;

class EventFile extends Model
{
    protected $table = 'events__files';
    protected $guarded = [];

    protected $appends = [
        'file_url',
        'formatted_file_size',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function getFileUrlAttribute(): string
    {
        return asset("storage/{$this->file_path}");
    }

    public function getFormattedFileSizeAttribute(): string
    {
        if (! $this->file_size) return 'Tamaño desconocido';

        $bytes = (int) $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type ?? '', 'image/');
    }
}
