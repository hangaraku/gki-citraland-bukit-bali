<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorshipSession extends Model
{
    protected $fillable = [
        'worship_service_id',
        'date',
        'time',
        'location',
        'notes',
        'status',
        'expected_attendance',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function worshipService(): BelongsTo
    {
        return $this->belongsTo(WorshipService::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(WorshipAttendance::class);
    }

    public function getDatetimeAttribute(): string
    {
        return $this->date->format('Y-m-d') . ' ' . $this->time;
    }

    public function getAttendanceCountAttribute(): int
    {
        return $this->attendances()->count();
    }
}
