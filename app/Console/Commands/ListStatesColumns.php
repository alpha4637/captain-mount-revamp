<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ListStatesColumns extends Command
{
    protected $signature = 'world:states-columns';
    protected $description = 'List all columns in the states table of world.sqlite3';

    public function handle()
    {
        $columns = DB::connection('world')->select("PRAGMA table_info(states);");
        foreach ($columns as $column) {
            $this->line($column->name);
        }
        return 0;
    }
}
