<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Commission extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get all boards for this commission.
     */
    public function boards(): HasMany
    {
        return $this->hasMany(CommissionBoard::class);
    }

    /**
     * Get the active board for this commission.
     */
    public function activeBoard()
    {
        return $this->hasOne(CommissionBoard::class)->where('is_active', true);
    }

    /**
     * Get all activities for this commission.
     */
    public function activities(): HasMany
    {
        return $this->hasMany(CommissionActivity::class);
    }
}
