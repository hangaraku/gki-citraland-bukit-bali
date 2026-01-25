<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommissionBoard extends Model
{
    protected $fillable = [
        'commission_id',
        'church_official_id',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the commission for this board.
     */
    public function commission(): BelongsTo
    {
        return $this->belongsTo(Commission::class);
    }

    /**
     * Get the majelis pendamping (church official) for this board.
     */
    public function churchOfficial(): BelongsTo
    {
        return $this->belongsTo(ChurchOfficial::class);
    }

    /**
     * Get all members of this board.
     */
    public function members(): HasMany
    {
        return $this->hasMany(CommissionBoardMember::class);
    }

    /**
     * Get the ketua (chairman) of this board.
     */
    public function ketua()
    {
        return $this->hasOne(CommissionBoardMember::class)->where('role', 'ketua');
    }

    /**
     * Get the wakil ketua (vice chairman) of this board.
     */
    public function wakilKetua()
    {
        return $this->hasOne(CommissionBoardMember::class)->where('role', 'wakil_ketua');
    }

    /**
     * Get the sekretaris (secretary) of this board.
     */
    public function sekretaris()
    {
        return $this->hasOne(CommissionBoardMember::class)->where('role', 'sekretaris');
    }

    /**
     * Get the bendahara (treasurer) of this board.
     */
    public function bendahara()
    {
        return $this->hasOne(CommissionBoardMember::class)->where('role', 'bendahara');
    }

    /**
     * Get all anggota (members) of this board.
     */
    public function anggota()
    {
        return $this->hasMany(CommissionBoardMember::class)->where('role', 'anggota');
    }

    /**
     * Get all activities for this board.
     */
    public function activities(): HasMany
    {
        return $this->hasMany(CommissionActivity::class);
    }
}
