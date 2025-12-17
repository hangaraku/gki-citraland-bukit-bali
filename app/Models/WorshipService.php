<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class WorshipService extends Model
{
    protected $fillable = ['name', 'qr_code', 'description', 'day_of_week', 'default_time'];

    protected function casts(): array
    {
        return [
            'default_time' => 'datetime',
        ];
    }

    public function getDefaultTimeFormattedAttribute(): ?string
    {
        return $this->default_time ? Carbon::parse($this->default_time)->format('H:i') : null;
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($worshipService) {
            $worshipService->qr_code = 'WS-' . Str::upper(Str::random(8));
        });
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(WorshipSession::class);
    }

    public function worshipSessions(): HasMany
    {
        return $this->sessions();
    }

    public function getQrCodeUrlAttribute(): string
    {
        return route('worship.scan', ['qr_code' => $this->qr_code]);
    }
}
