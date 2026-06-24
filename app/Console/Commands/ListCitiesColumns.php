<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ListCitiesColumns extends Command
{
    protected $signature = 'world:cities-columns';
    protected $description = 'List all columns in the cities table of world.sqlite3';

    public function handle()
    {
        $columns = DB::connection('world')->select("PRAGMA table_info(cities);");
        foreach ($columns as $column) {
            $this->line($column->name);
        }
        return 0;
    }
}
