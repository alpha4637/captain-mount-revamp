<?php

use Illuminate\Support\Facades\DB;

// This script will print all table names in the world.sqlite3 database
$tables = DB::connection('world')->select("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name;");

foreach ($tables as $table) {
    echo $table->name . "\n";
}
