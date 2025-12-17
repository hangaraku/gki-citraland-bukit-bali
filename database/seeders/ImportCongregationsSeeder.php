<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Congregation;
use App\Models\Ethnic;
use App\Models\Sector;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ImportCongregationsSeeder extends Seeder
{
    public function run(): void
    {
        $filePath = public_path('data_jemaat.csv');

        if (!File::exists($filePath)) {
            $this->command->warn("File {$filePath} not found!");
            return;
        }

        $file = fopen($filePath, 'r');
        $header = fgetcsv($file);

        $count = 0;
        $skipped = 0;

        while (($row = fgetcsv($file)) !== false) {
            // Skip empty rows
            if (empty(array_filter($row))) {
                continue;
            }

            try {
                $this->importCongregation($header, $row);
                $count++;
            } catch (\Exception $e) {
                $skipped++;
                $this->command->warn("Skipped row: " . $e->getMessage());
            }
        }

        fclose($file);

        $this->command->info("Imported {$count} congregations");
        if ($skipped > 0) {
            $this->command->warn("Skipped {$skipped} rows");
        }
    }

    private function importCongregation(array $header, array $row): void
    {
        $data = array_combine($header, $row);

        // Skip if no name
        if (empty($data['NAMA AKTE KELAHIRAN']) && empty($data['NAMA KTP'])) {
            return;
        }

        $congregation = new Congregation();

        // Basic info
        $congregation->birth_certificate_name = $this->cleanValue($data['NAMA AKTE KELAHIRAN'] ?? null);
        $congregation->id_card_name = $this->cleanValue($data['NAMA KTP'] ?? null);
        $congregation->address = $this->cleanValue($data['ALAMAT'] ?? null);

        // City
        if (!empty($data['KOTA'])) {
            $cityName = $this->cleanValue($data['KOTA']);
            // Remove " - Surabaya" suffix if exists
            $cityName = str_replace(' - Surabaya', '', $cityName);
            $cityName = str_replace('CitraLand', 'Surabaya', $cityName);
            $cityName = str_replace('CitraLand Utara', 'Surabaya', $cityName);
            $cityName = str_replace('CLU', 'Surabaya', $cityName);
            $cityName = str_replace('WIYUNG', 'Surabaya', $cityName);
            $cityName = str_replace('MENGANTI', 'Gresik', $cityName);

            // Try exact match first
            $city = City::where('name', $cityName)->first();
            
            // Try LIKE if exact match fails
            if (!$city) {
                $city = City::where('name', 'LIKE', "%{$cityName}%")->first();
            }
            
            // Try to find Surabaya if city name contains Surabaya
            if (!$city && (stripos($cityName, 'Surabaya') !== false)) {
                $city = City::where('name', 'LIKE', '%SURABAYA%')->first();
            }

            if ($city) {
                $congregation->city_id = $city->id;
            }
        }

        // Sector
        if (!empty($data['SEKTOR'])) {
            $sectorName = $this->cleanValue($data['SEKTOR']);
            $sector = Sector::firstOrCreate(['name' => $sectorName]);
            $congregation->sector_id = $sector->id;
        }

        // Phone numbers
        $congregation->telephone_number = $this->cleanValue($data['NO TELP'] ?? null);
        $congregation->phone_number = $this->cleanValue($data['NO HP'] ?? null);

        // Gender
        if (!empty($data['JK'])) {
            $gender = strtoupper(trim($data['JK']));
            $congregation->gender = match ($gender) {
                'L' => 'Male',
                'P' => 'Female',
                default => null,
            };
        }

        // Birthplace
        if (!empty($data['TEMPAT LAHIR'])) {
            $birthplaceName = $this->cleanValue($data['TEMPAT LAHIR']);
            // Try exact match first
            $city = City::where('name', $birthplaceName)->first();
            
            // Try LIKE if exact match fails
            if (!$city) {
                $city = City::where('name', 'LIKE', "%{$birthplaceName}%")->first();
            }

            if ($city) {
                $congregation->birthplace_id = $city->id;
            }
        }

        // Birthdate
        if (!empty($data['T LAHIR'])) {
            $birthdate = $this->parseDate($data['T LAHIR']);
            if ($birthdate) {
                $congregation->birthdate = $birthdate;
            }
        }

        // Ethnic
        if (!empty($data['SUKU/ETNIS'])) {
            $ethnicName = $this->cleanValue($data['SUKU/ETNIS']);
            $ethnic = Ethnic::firstOrCreate(['name' => $ethnicName]);
            $congregation->ethnic_id = $ethnic->id;
        }

        // Blood type
        if (!empty($data['GOL. DARAH'])) {
            $bloodType = strtoupper(trim($data['GOL. DARAH']));
            if (in_array($bloodType, ['A', 'B', 'AB', 'O'])) {
                $congregation->blood_type = $bloodType;
            }
        }

        // Interest
        if (!empty($data['MINAT/KEAHLIAN'])) {
            $congregation->interest = $this->cleanValue($data['MINAT/KEAHLIAN']);
        }

        // Deceased place
        if (!empty($data['KOTA MENINGGAL'])) {
            $deceasedPlaceName = $this->cleanValue($data['KOTA MENINGGAL']);
            // Try exact match first
            $city = City::where('name', $deceasedPlaceName)->first();
            
            // Try LIKE if exact match fails
            if (!$city) {
                $city = City::where('name', 'LIKE', "%{$deceasedPlaceName}%")->first();
            }

            if ($city) {
                $congregation->deceased_place_id = $city->id;
            }
        }

        // Deceased date
        if (!empty($data['TANGGAL MENINGGAL'])) {
            $deceasedDate = $this->parseDate($data['TANGGAL MENINGGAL']);
            if ($deceasedDate) {
                $congregation->deceased_date = $deceasedDate;
            }
        }

        // Type (from KET or B/S20 column)
        if (!empty($data['KET'])) {
            $congregation->type = $this->cleanValue($data['KET']);
        } elseif (!empty($data['B/S20'])) {
            $congregation->type = $this->cleanValue($data['B/S20']);
        }

        $congregation->save();
    }

    private function cleanValue(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        $value = trim($value);
        return $value === '' ? null : $value;
    }

    private function parseDate(?string $dateString): ?\Carbon\Carbon
    {
        if (empty($dateString)) {
            return null;
        }

        $dateString = trim($dateString);

        // Try different date formats
        $formats = [
            'd-M-y',
            'd-M-Y',
            'd/m/y',
            'd/m/Y',
            'Y-m-d',
            'd-m-y',
            'd-m-Y',
        ];

        foreach ($formats as $format) {
            try {
                $date = Carbon::createFromFormat($format, $dateString);
                if ($date) {
                    return $date;
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        // Try Carbon parse as fallback
        try {
            return Carbon::parse($dateString);
        } catch (\Exception $e) {
            return null;
        }
    }
}
