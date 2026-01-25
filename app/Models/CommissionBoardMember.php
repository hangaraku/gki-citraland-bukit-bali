<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionBoardMember extends Model
{
    protected $fillable = [
        'commission_board_id',
        'congregation_id',
        'role',
    ];

    public const ROLE_KETUA = 'ketua';

    public const ROLE_WAKIL_KETUA = 'wakil_ketua';

    public const ROLE_SEKRETARIS = 'sekretaris';

    public const ROLE_BENDAHARA = 'bendahara';

    public const ROLE_ANGGOTA = 'anggota';

    public const ROLES = [
        self::ROLE_KETUA => 'Ketua',
        self::ROLE_WAKIL_KETUA => 'Wakil Ketua',
        self::ROLE_SEKRETARIS => 'Sekretaris',
        self::ROLE_BENDAHARA => 'Bendahara',
        self::ROLE_ANGGOTA => 'Anggota',
    ];

    /**
     * Get the commission board this member belongs to.
     */
    public function commissionBoard(): BelongsTo
    {
        return $this->belongsTo(CommissionBoard::class);
    }

    /**
     * Get the congregation (jemaat) for this member.
     */
    public function congregation(): BelongsTo
    {
        return $this->belongsTo(Congregation::class);
    }

    /**
     * Get the role label.
     */
    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }
}
