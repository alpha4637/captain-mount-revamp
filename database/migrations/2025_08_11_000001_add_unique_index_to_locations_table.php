<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Only create the index if it does not already exist
        \Illuminate\Support\Facades\DB::statement('
            CREATE UNIQUE INDEX IF NOT EXISTS locations_name_type_parent_unique
            ON locations (name, type, parent_id)
        ');
    }

    public function down(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->dropUnique('locations_name_type_parent_unique');
        });
    }
};
