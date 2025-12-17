<?php

namespace Database\Seeders;

use App\Models\AcademicFaculty;
use Illuminate\Database\Seeder;

class AcademicFacultySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faculties = [
            'Teknik',
            'Ekonomi',
            'Hukum',
            'Kedokteran',
            'Pertanian',
            'Pendidikan',
            'Ilmu Sosial dan Ilmu Politik',
            'Sastra',
            'Psikologi',
            'Farmasi',
            'Kesehatan Masyarakat',
            'Teknologi Informasi',
        ];

        foreach ($faculties as $faculty) {
            AcademicFaculty::firstOrCreate(['name' => $faculty]);
        }
    }
}
