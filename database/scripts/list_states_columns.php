<?php

use Illuminate\Support\Facades\DB;

// Print columns for the 'states' table in the world.sqlite3 database
$columns = DB::connection('world')->select("PRAGMA table_info(states);");
foreach ($columns as $column) {
    echo $column->name . "\n";
}
