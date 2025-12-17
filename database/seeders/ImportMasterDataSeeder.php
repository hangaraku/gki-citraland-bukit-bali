<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ImportMasterDataSeeder extends Seeder
{
    private array $provinceMapping = [];
    private array $cityMapping = [];
    private array $districtMapping = [];

    public function run(): void
    {
        $this->command->info('Importing Provinces...');
        $this->importProvinces();

        $this->command->info('Importing Cities/Regencies...');
        $this->importCities();

        $this->command->info('Importing Districts...');
        $this->importDistricts();

        $this->command->info('Importing Villages...');
        $this->importVillages();

        $this->command->info('Master data import completed!');
    }

    private function importProvinces(): void
    {
        $filePath = public_path('provinces.csv');

        if (!File::exists($filePath)) {
            $this->command->warn("File {$filePath} not found!");
            return;
        }

        $file = fopen($filePath, 'r');
        $header = fgetcsv($file); // Skip header

        $csvIdToDbId = [];
        $provinces = [];
        while (($row = fgetcsv($file)) !== false) {
            if (count($row) < 2 || empty($row[1])) {
                continue;
            }

            $csvId = (int) $row[0];
            $name = trim($row[1]);

            $province = \App\Models\Province::firstOrCreate(
                ['name' => $name],
                ['name' => $name]
            );

            $csvIdToDbId[$csvId] = $province->id;
        }
        fclose($file);

        // Store mapping for use in cities import
        $this->provinceMapping = $csvIdToDbId;

        $this->command->info('Imported ' . count($csvIdToDbId) . ' provinces');
    }

    private function importCities(): void
    {
        $filePath = public_path('regencies.csv');

        if (!File::exists($filePath)) {
            $this->command->warn("File {$filePath} not found!");
            return;
        }

        $file = fopen($filePath, 'r');
        $header = fgetcsv($file); // Skip header

        $csvIdToDbId = [];
        while (($row = fgetcsv($file)) !== false) {
            if (count($row) < 3 || empty($row[2])) {
                continue;
            }

            $csvId = (int) $row[0];
            $csvProvinceId = (int) $row[1];
            $name = trim($row[2]);

            // Get province_id from mapping
            $provinceId = $this->provinceMapping[$csvProvinceId] ?? null;

            if (!$provinceId) {
                continue; // Skip if province not found
            }

            $city = \App\Models\City::firstOrCreate(
                ['name' => $name, 'province_id' => $provinceId],
                ['name' => $name, 'province_id' => $provinceId]
            );

            $csvIdToDbId[$csvId] = $city->id;
        }
        fclose($file);

        // Store mapping for use in districts import
        $this->cityMapping = $csvIdToDbId;

        $this->command->info('Imported ' . count($csvIdToDbId) . ' cities/regencies');
    }

    private function importDistricts(): void
    {
        $filePath = public_path('districts.csv');

        if (!File::exists($filePath)) {
            $this->command->warn("File {$filePath} not found!");
            return;
        }

        $file = fopen($filePath, 'r');
        $header = fgetcsv($file); // Skip header

        $csvIdToDbId = [];
        while (($row = fgetcsv($file)) !== false) {
            if (count($row) < 3 || empty($row[2])) {
                continue;
            }

            $csvId = (int) $row[0];
            $csvCityId = (int) $row[1];
            $name = trim($row[2]);

            // Get city_id from mapping
            $cityId = $this->cityMapping[$csvCityId] ?? null;

            if (!$cityId) {
                continue; // Skip if city not found
            }

            $district = \App\Models\District::firstOrCreate(
                ['name' => $name, 'city_id' => $cityId],
                ['name' => $name, 'city_id' => $cityId]
            );

            $csvIdToDbId[$csvId] = $district->id;
        }
        fclose($file);

        // Store mapping for use in villages import
        $this->districtMapping = $csvIdToDbId;

        $this->command->info('Imported ' . count($csvIdToDbId) . ' districts');
    }

    private function importVillages(): void
    {
        $filePath = public_path('villages.csv');

        if (!File::exists($filePath)) {
            $this->command->warn("File {$filePath} not found!");
            return;
        }

        $file = fopen($filePath, 'r');
        $header = fgetcsv($file); // Skip header

        $count = 0;
        $batch = [];
        $batchSize = 500;

        while (($row = fgetcsv($file)) !== false) {
            if (count($row) < 3 || empty($row[2])) {
                continue;
            }

            $csvDistrictId = (int) $row[1];
            $name = trim($row[2]);

            // Get district_id from mapping
            $districtId = $this->districtMapping[$csvDistrictId] ?? null;

            if (!$districtId) {
                continue; // Skip if district not found
            }

            $batch[] = [
                'district_id' => $districtId,
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $count++;

            // Insert in chunks to avoid memory issues
            if (count($batch) >= $batchSize) {
                \App\Models\Village::insert($batch);
                $batch = [];
            }
        }
        fclose($file);

        // Insert remaining
        if (!empty($batch)) {
            \App\Models\Village::insert($batch);
        }

        $this->command->info('Imported ' . $count . ' villages');
    }
}
