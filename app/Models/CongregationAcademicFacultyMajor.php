<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CongregationAcademicFacultyMajor extends Model
{
    protected $fillable = ['academic_faculty_major_id', 'date'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function academicFacultyMajor(): BelongsTo
    {
        return $this->belongsTo(AcademicFacultyMajor::class);
    }
}
