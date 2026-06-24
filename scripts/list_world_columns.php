<?php
// List columns for each table in world.sqlite3 for mapping
$db = new PDO('sqlite:' . __DIR__ . '/../world.sqlite3');
$tables = ['cities', 'countries', 'regions', 'states', 'subregions'];
foreach ($tables as $table) {
    echo "Table: $table\n";
    foreach ($db->query("PRAGMA table_info($table)") as $col) {
        echo "  {$col['name']} ({$col['type']})\n";
    }
    echo "\n";
}
