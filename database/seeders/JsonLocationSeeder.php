<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Models\Location;

class JsonLocationSeeder extends Seeder
{
    public function run(): void
    {
        try {
            ini_set('memory_limit', '2G');
            // Clear all locations
            Location::truncate();

            $jsonPath = base_path('countries+states+cities.json');
            $data = json_decode(File::get($jsonPath), true);
            $now = now();

            $countryIdMap = [];
            $stateIdMap = [];
            $cityRows = [];

            // Insert countries
            foreach ($data as $country) {
                $countryRow = [
                    'name' => $country['name'],
                    'type' => 'country',
                    'parent_id' => null,
                    'slug' => str($country['name'])->slug() . '-country-' . $country['id'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $countryId = Location::insertGetId($countryRow);
                $countryIdMap[$country['id']] = $countryId;

                // Insert states
                if (!empty($country['states'])) {
                    foreach ($country['states'] as $state) {
                        $stateRow = [
                            'name' => $state['name'],
                            'type' => 'state',
                            'parent_id' => $countryId,
                            'slug' => str($state['name'])->slug() . '-state-' . $state['id'],
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                        $stateId = Location::insertGetId($stateRow);
                        $stateIdMap[$state['id']] = $stateId;

                        // Prepare cities for batch insert
                        if (!empty($state['cities'])) {
                            foreach ($state['cities'] as $city) {
                                if ($city['name'] === 'Agra') {
                                    echo "[Seeder] Inserting Agra: country={$country['name']}, state={$state['name']}, city_id={$city['id']}\n";
                                }
                                $cityRows[] = [
                                    'name' => $city['name'],
                                    'type' => 'city',
                                    'parent_id' => $stateId,
                                    'slug' => str($city['name'])->slug() . '-city-' . $city['id'],
                                    'created_at' => $now,
                                    'updated_at' => $now,
                                ];
                            }
                        }
                    }
                }
            }
            // Insert all cities in chunks
            foreach (array_chunk($cityRows, 1000) as $chunk) {
                Location::insert($chunk);
            }
        } catch (\Throwable $e) {
            echo "[Seeder Exception] " . $e->getMessage() . "\n";
            echo $e->getTraceAsString() . "\n";
        }
    }
}
