<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\County;
use App\Models\ZipCode;
use Illuminate\Database\Seeder;
use RuntimeException;

class ZipCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countiesPath = database_path('counties_import.csv');
        $citiesPath = database_path('place_names_import.csv');
        $zipCodesPath = database_path('zip_codes_import.csv');

        $this->command?->info("\nImporting counties...");
        $countyIdMap = $this->importCounties($countiesPath);

        $this->command?->info("Importing cities...");
        $cityIdMap = $this->importCities($citiesPath, $countyIdMap);

        $this->command?->info("Importing zip codes...");
        $this->importZipCodes($zipCodesPath, $cityIdMap);

        $this->command?->info("\nZip codes, place names and counties imported successfully.");
    }

    /**
     * @return array<int, int>
     */
    private function importCounties(string $path): array
    {
        $rows = $this->readCsv($path);
        $map = [];

        foreach ($rows as $row) {
            $externalId = (int) ($row['id'] ?? 0);
            $name = trim((string) ($row['name'] ?? ''));

            if ($externalId <= 0 || $name === '') {
                continue;
            }

            $county = County::query()->firstOrCreate(['name' => $name]);
            $map[$externalId] = $county->id;
        }

        return $map;
    }

    /**
     * @param array<int, int> $countyIdMap
     *
     * @return array<int, int>
     */
    private function importCities(string $path, array $countyIdMap): array
    {
        $rows = $this->readCsv($path);
        $map = [];

        foreach ($rows as $row) {
            $externalId = (int) ($row['id'] ?? 0);
            $name = trim((string) ($row['name'] ?? ''));
            $externalCountyId = (int) ($row['county_id'] ?? 0);

            if ($externalId <= 0 || $name === '') {
                continue;
            }

            $countyId = $countyIdMap[$externalCountyId] ?? null;

            $city = City::query()->firstOrCreate([
                'name' => $name,
                'county_id' => $countyId,
            ]);

            $map[$externalId] = $city->id;
        }

        return $map;
    }

    /**
     * @param array<int, int> $cityIdMap
     */
    private function importZipCodes(string $path, array $cityIdMap): void
    {
        $rows = $this->readCsv($path);

        foreach ($rows as $row) {
            $zipCode = trim((string) ($row['code'] ?? ''));
            $externalPlaceId = (int) ($row['place_name_id'] ?? 0);
            $cityId = $cityIdMap[$externalPlaceId] ?? null;

            if ($zipCode === '' || $cityId === null) {
                continue;
            }

            ZipCode::query()->updateOrCreate([
                'zip_code' => $zipCode,
                'city_id' => $cityId,
            ]);
        }
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function readCsv(string $path): array
    {
        if (! is_file($path)) {
            throw new RuntimeException("CSV file not found: {$path}");
        }

        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw new RuntimeException("Unable to open CSV file: {$path}");
        }

        $rows = [];
        $headers = null;

        while (($line = fgetcsv($handle, separator: ',', escape: '\\')) !== false) {
            if ($headers === null) {
                $headers = array_map(
                    static function ($header) {
                        $header = trim((string) $header);

                        return ltrim($header, "\xEF\xBB\xBF");
                    },
                    $line
                );
                continue;
            }

            if (count($line) !== count($headers)) {
                continue;
            }

            $values = array_map(static fn ($value) => trim((string) $value), $line);
            $row = array_combine($headers, $values);

            if ($row === false) {
                continue;
            }

            $rows[] = $row;
        }

        fclose($handle);

        return $rows;
    }
}
