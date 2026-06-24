<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            // Example locations, add more as needed
            ['name' => 'Kathmandu', 'type' => 'city', 'parent_id' => null, 'slug' => 'kathmandu'],
            ['name' => 'Pokhara', 'type' => 'city', 'parent_id' => null, 'slug' => 'pokhara'],
            ['name' => 'Lukla', 'type' => 'city', 'parent_id' => null, 'slug' => 'lukla'],
            ['name' => 'Namche Bazaar', 'type' => 'city', 'parent_id' => null, 'slug' => 'namche-bazaar'],
            ['name' => 'Everest Region', 'type' => 'region', 'parent_id' => null, 'slug' => 'everest-region'],
        ];

        foreach ($locations as $loc) {
            Location::firstOrCreate(
                [
                    'name' => $loc['name'],
                    'type' => $loc['type'],
                    'parent_id' => $loc['parent_id']
                ],
                [
                    'slug' => $loc['slug']
                ]
            );
        }
    }
}
