<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChurchOfficial extends Model
{
    protected $fillable = [
        'congregation_id',
        'position_id',
        'is_active',
        'start_date',
        'end_date',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    /**
     * Get the congregation for this position assignment.
     */
    public function congregation(): BelongsTo
    {
        return $this->belongsTo(Congregation::class);
    }

    /**
     * Get the position for this assignment.
     */
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }
}
