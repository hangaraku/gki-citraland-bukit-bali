<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionActivityAttendance extends Model
{
    protected $fillable = [
        'commission_activity_id',
        'commission_board_member_id',
        'other_attendee_name',
        'is_present',
    ];

    protected function casts(): array
    {
        return [
            'is_present' => 'boolean',
        ];
    }

    /**
     * Get the activity this attendance belongs to.
     */
    public function commissionActivity(): BelongsTo
    {
        return $this->belongsTo(CommissionActivity::class);
    }

    /**
     * Get the board member for this attendance (if member).
     */
    public function commissionBoardMember(): BelongsTo
    {
        return $this->belongsTo(CommissionBoardMember::class);
    }

    /**
     * Get the attendee name (either from member or other_attendee_name).
     */
    public function getAttendeeNameAttribute(): string
    {
        if ($this->commissionBoardMember) {
            return $this->commissionBoardMember->congregation->id_card_name;
        }

        return $this->other_attendee_name ?? '-';
    }
}
