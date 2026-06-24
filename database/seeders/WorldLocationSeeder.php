<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Location;

class WorldLocationSeeder extends Seeder
{
    public function run(): void
    {
        ini_set('memory_limit', '1G'); // Increase memory limit for large imports
        // Import countries in chunks
        $countryIdMap = [];
        DB::connection('world')->table('countries')->orderBy('id')->chunk(500, function ($countries) use (&$countryIdMap) {
            $toInsert = [];
            foreach ($countries as $country) {
                $slug = str($country->name)->slug() . '-country-' . $country->id;
                $toInsert[] = [
                    'name' => $country->name,
                    'type' => 'country',
                    'parent_id' => null,
                    'slug' => $slug,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            // Upsert by slug
            Location::upsert($toInsert, ['slug']);
            // Map world country_id to Location id
            foreach ($countries as $country) {
                $slug = str($country->name)->slug() . '-country-' . $country->id;
                $loc = Location::where('slug', $slug)->first();
                if ($loc) $countryIdMap[$country->id] = $loc->id;
            }
        });

        // Check if Agra exists in source cities table
        $agraCity = DB::connection('world')->table('cities')->where('name', 'like', '%Agra%')->first();
        if ($agraCity) {
            echo "[Seeder] Found Agra in world cities: ID={$agraCity->id}, name={$agraCity->name}\n";
        } else {
            echo "[Seeder] Agra NOT FOUND in world cities table!\n";
        }

        // Import states in chunks
        $stateIdMap = [];
        DB::connection('world')->table('states')->orderBy('id')->chunk(500, function ($states) use (&$countryIdMap, &$stateIdMap) {
            $toInsert = [];
            foreach ($states as $state) {
                $parentId = $countryIdMap[$state->country_id] ?? null;
                $slug = str($state->name)->slug() . '-state-' . $state->id;
                $toInsert[] = [
                    'name' => $state->name,
                    'type' => 'state',
                    'parent_id' => $parentId,
                    'slug' => $slug,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            Location::upsert($toInsert, ['slug']);
            foreach ($states as $state) {
                $slug = str($state->name)->slug() . '-state-' . $state->id;
                $loc = Location::where('slug', $slug)->first();
                if ($loc) $stateIdMap[$state->id] = $loc->id;
            }
        });

        // Import cities in chunks
        DB::connection('world')->table('cities')->orderBy('id')->chunk(500, function ($cities) use (&$stateIdMap) {
            $toInsert = [];
            foreach ($cities as $city) {
                $parentId = $stateIdMap[$city->state_id] ?? null;
                $slug = str($city->name)->slug() . '-city-' . $city->id;
                $toInsert[] = [
                    'name' => $city->name,
                    'type' => 'city',
                    'parent_id' => $parentId,
                    'slug' => $slug,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            Location::upsert($toInsert, ['slug']);
        });

        // Check if Agra was imported into locations
        $agraLoc = Location::where('name', 'like', '%Agra%')->where('type', 'city')->first();
        if ($agraLoc) {
            echo "[Seeder] Agra imported into locations: ID={$agraLoc->id}, slug={$agraLoc->slug}\n";
        } else {
            echo "[Seeder] Agra NOT FOUND in locations after import!\n";
        }
    }
}
