<?php

namespace Database\Seeders;

use App\Models\CongregationRelationType;
use Illuminate\Database\Seeder;

class CongregationRelationTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $relationTypes = [
            'Ayah',
            'Ibu',
            'Anak',
            'Suami',
            'Istri',
            'Saudara',
            'Saudari',
            'Kakek',
            'Nenek',
            'Cucu',
            'Paman',
            'Bibi',
            'Keponakan',
            'Menantu',
            'Mertua',
        ];

        foreach ($relationTypes as $type) {
            CongregationRelationType::firstOrCreate(['name' => $type]);
        }
    }
}
