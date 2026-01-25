<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommissionActivity extends Model
{
    protected $fillable = [
        'commission_id',
        'commission_board_id',
        'type',
        'title',
        'activity_date',
        'minutes',
        'action_plan',
        'next_meeting_date',
    ];

    public const TYPE_RAPAT = 'rapat';

    public const TYPE_GLADI_KOTOR = 'gladi_kotor';

    public const TYPE_GLADI_BERSIH = 'gladi_bersih';

    public const TYPE_SOSIALISASI = 'sosialisasi';

    public const TYPES = [
        self::TYPE_RAPAT => 'Rapat',
        self::TYPE_GLADI_KOTOR => 'Gladi Kotor',
        self::TYPE_GLADI_BERSIH => 'Gladi Bersih',
        self::TYPE_SOSIALISASI => 'Sosialisasi',
    ];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'next_meeting_date' => 'date',
        ];
    }

    /**
     * Get the commission that owns this activity.
     */
    public function commission(): BelongsTo
    {
        return $this->belongsTo(Commission::class);
    }

    /**
     * Get the commission board that owns this activity.
     */
    public function commissionBoard(): BelongsTo
    {
        return $this->belongsTo(CommissionBoard::class);
    }

    /**
     * Get the attendances for this activity.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(CommissionActivityAttendance::class);
    }

    /**
     * Get the type label.
     */
    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
