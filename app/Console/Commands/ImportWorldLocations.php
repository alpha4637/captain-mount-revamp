<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportWorldLocations extends Command
{
    protected $signature = 'import:world-locations';
    protected $description = 'Import locations from world.sqlite3 into locations table';

    public function handle()
    {
        ini_set('memory_limit', '1G');
        $worldDb = new \PDO('sqlite:' . base_path('world.sqlite3'));
        $countryIdMap = [];
        $stateIdMap = [];

        // Import countries (deduplicated by name, type)
        $countryStmt = $worldDb->query('SELECT * FROM countries');
        while ($country = $countryStmt->fetch(\PDO::FETCH_ASSOC)) {
            $existing = DB::table('locations')->where([
                ['name', '=', $country['name']],
                ['type', '=', 'country'],
            ])->first();
            if ($existing) {
                $id = $existing->id;
            } else {
                $id = DB::table('locations')->insertGetId([
                    'name' => $country['name'],
                    'type' => 'country',
                    'latitude' => $country['latitude'] ?? null,
                    'longitude' => $country['longitude'] ?? null,
                    'parent_id' => null,
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            $countryIdMap[$country['id']] = $id;
        }

        // Import states (deduplicated by name, type, parent_id)
        $stateStmt = $worldDb->query('SELECT * FROM states');
        while ($state = $stateStmt->fetch(\PDO::FETCH_ASSOC)) {
            $parentId = $state['country_id'] ?? null;
            $parentDbId = $parentId && isset($countryIdMap[$parentId]) ? $countryIdMap[$parentId] : null;
            $existing = DB::table('locations')->where([
                ['name', '=', $state['name']],
                ['type', '=', 'state'],
                ['parent_id', '=', $parentDbId],
            ])->first();
            if ($existing) {
                $id = $existing->id;
            } else {
                $id = DB::table('locations')->insertGetId([
                    'name' => $state['name'],
                    'type' => 'state',
                    'latitude' => $state['latitude'] ?? null,
                    'longitude' => $state['longitude'] ?? null,
                    'parent_id' => $parentDbId,
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            $stateIdMap[$state['id']] = $id;
        }

        // Import cities (deduplicated by name, type, parent_id)
        $cityStmt = $worldDb->query('SELECT * FROM cities');
        $cityCount = 0;
        $cityDedupSet = [];
        while ($city = $cityStmt->fetch(\PDO::FETCH_ASSOC)) {
            $parentId = $city['state_id'] ?? null;
            $parentDbId = $parentId && isset($stateIdMap[$parentId]) ? $stateIdMap[$parentId] : null;
            $dedupKey = strtolower(trim($city['name'])) . '|' . $parentDbId;
            if (isset($cityDedupSet[$dedupKey])) {
                continue; // skip duplicate city for this parent
            }
            $cityDedupSet[$dedupKey] = true;
            $existing = DB::table('locations')->where([
                ['name', '=', $city['name']],
                ['type', '=', 'city'],
                ['parent_id', '=', $parentDbId],
            ])->first();
            if (!$existing) {
                DB::table('locations')->insert([
                    'name' => $city['name'],
                    'type' => 'city',
                    'latitude' => $city['latitude'] ?? null,
                    'longitude' => $city['longitude'] ?? null,
                    'parent_id' => $parentDbId,
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            $cityCount++;
            if ($cityCount % 1000 === 0) {
                $this->info("Imported $cityCount cities so far...");
            }
        }
        $this->info('Import complete.');
    }
}
