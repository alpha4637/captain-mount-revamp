<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('treks', function (Blueprint $table) {
            if (! Schema::hasColumn('treks', 'trek_distance')) {
                $table->decimal('trek_distance', 8, 2)->nullable()->after('duration_days');
            }
            if (! Schema::hasColumn('treks', 'max_altitude')) {
                $table->integer('max_altitude')->nullable()->after('trek_distance');
            }
            if (! Schema::hasColumn('treks', 'region')) {
                $table->string('region')->nullable()->after('max_altitude');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('treks', function (Blueprint $table) {
            $table->dropColumn(['trek_distance', 'max_altitude', 'region']);
        });
    }
};
