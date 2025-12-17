<?php

namespace Database\Seeders;

use App\Models\Ethnic;
use Illuminate\Database\Seeder;

class EthnicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ethnics = [
            'Jawa',
            'Sunda',
            'Batak',
            'Madura',
            'Betawi',
            'Minangkabau',
            'Bugis',
            'Melayu',
            'Banjar',
            'Bali',
            'Aceh',
            'Dayak',
            'Sasak',
            'Makassar',
            'Cina',
            'Arab',
            'India',
            'Lainnya',
        ];

        foreach ($ethnics as $ethnic) {
            Ethnic::firstOrCreate(['name' => $ethnic]);
        }
    }
}
