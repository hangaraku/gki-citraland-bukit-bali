<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Congregation extends Model
{
    protected $fillable = [
        'member_status',
        'name',
        'phone',
        'ethnic_id',
        'birthplace_id',
        'city_id',
        'sector_id',
        'congregation_academic_faculty_major_id',
        'deceased_place_id',
        'birth_certificate_name',
        'id_card_name',
        'address',
        'phone_number',
        'telephone_number',
        'gender',
        'birthdate',
        'interest',
        'blood_type',
        'deceased_date',
        'district',
        'type',
    ];

    protected function casts(): array
    {
        return [
            'birthdate' => 'date',
            'deceased_date' => 'date',
        ];
    }

    public function ethnic(): BelongsTo
    {
        return $this->belongsTo(Ethnic::class);
    }

    public function birthplace(): BelongsTo
    {
        return $this->belongsTo(City::class, 'birthplace_id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    public function congregationAcademicFacultyMajor(): BelongsTo
    {
        return $this->belongsTo(CongregationAcademicFacultyMajor::class);
    }

    public function deceasedPlace(): BelongsTo
    {
        return $this->belongsTo(City::class, 'deceased_place_id');
    }
}
