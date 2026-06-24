<?php
// List all tables in world.sqlite3 for debugging
$db = new PDO('sqlite:' . __DIR__ . '/../world.sqlite3');
foreach ($db->query("SELECT name FROM sqlite_master WHERE type='table'") as $row) {
    echo $row['name'] . PHP_EOL;
}
