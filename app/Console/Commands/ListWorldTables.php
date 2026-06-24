<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ListWorldTables extends Command
{
    protected $signature = 'world:tables';
    protected $description = 'List all tables in the world.sqlite3 database';

    public function handle()
    {
        $tables = DB::connection('world')->select("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name;");
        foreach ($tables as $table) {
            $this->line($table->name);
        }
        return 0;
    }
}
