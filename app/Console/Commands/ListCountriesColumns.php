<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ListCountriesColumns extends Command
{
    protected $signature = 'world:countries-columns';
    protected $description = 'List all columns in the countries table of world.sqlite3';

    public function handle()
    {
        $columns = DB::connection('world')->select("PRAGMA table_info(countries);");
        foreach ($columns as $column) {
            $this->line($column->name);
        }
        return 0;
    }
}
