<?php

namespace Database\Seeders;

use App\Models\Church;
use Illuminate\Database\Seeder;

class ChurchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $churches = [
            [
                'name' => 'GKI Citraland',
                'address' => 'Jl. Citraland, Surabaya',
            ],
        ];

        foreach ($churches as $church) {
            Church::firstOrCreate(
                ['name' => $church['name']],
                $church
            );
        }
    }
}
