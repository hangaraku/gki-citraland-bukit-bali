<?php

namespace Database\Seeders;

use App\Models\AcademicDegree;
use Illuminate\Database\Seeder;

class AcademicDegreeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $degrees = [
            'SD',
            'SMP',
            'SMA',
            'SMK',
            'D1',
            'D2',
            'D3',
            'D4',
            'S1',
            'S2',
            'S3',
        ];

        foreach ($degrees as $degree) {
            AcademicDegree::firstOrCreate(['name' => $degree]);
        }
    }
}
