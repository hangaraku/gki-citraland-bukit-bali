<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicFacultyMajor extends Model
{
    protected $fillable = ['academic_faculty_id', 'academic_degree_id', 'title', 'name'];

    public function academicFaculty(): BelongsTo
    {
        return $this->belongsTo(AcademicFaculty::class);
    }

    public function academicDegree(): BelongsTo
    {
        return $this->belongsTo(AcademicDegree::class);
    }
}
