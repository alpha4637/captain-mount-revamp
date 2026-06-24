<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->dropUnique('locations_name_type_parent_unique');
        });
    }

    public function down(): void
    {
        // No down, this is a fix migration
    }
};
