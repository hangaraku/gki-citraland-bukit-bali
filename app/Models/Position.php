<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Position extends Model
{
    protected $fillable = [
        'name',
        'type',
        'description',
    ];

    /**
     * Get the congregations that have this position.
     */
    public function congregations(): BelongsToMany
    {
        return $this->belongsToMany(Congregation::class, 'church_officials')
            ->withPivot(['is_active', 'start_date', 'end_date'])
            ->withTimestamps();
    }
}
