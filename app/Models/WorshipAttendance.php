<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorshipAttendance extends Model
{
    protected $fillable = [
        'congregation_id',
        'worship_session_id',
        'scanned_at',
        'scanned_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'scanned_at' => 'datetime',
        ];
    }

    public function congregation(): BelongsTo
    {
        return $this->belongsTo(Congregation::class);
    }

    public function worshipSession(): BelongsTo
    {
        return $this->belongsTo(WorshipSession::class);
    }
}
