<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Drop the duplicate index if it exists, robust for SQLite and other DBs
        $indexExists = collect(Schema::getIndexes('locations'))
            ->contains(fn ($index) => $index['name'] === 'locations_name_type_parent_unique');

        if ($indexExists) {
            Schema::table('locations', function (Blueprint $table) {
                $table->dropUnique('locations_name_type_parent_unique');
            });
        }
    }

    public function down(): void
    {
        // Optionally re-add the index
        Schema::table('locations', function (Blueprint $table) {
            $table->unique(['name', 'type', 'parent_id'], 'locations_name_type_parent_unique');
        });
    }
};
