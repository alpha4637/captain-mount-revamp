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
        if (! Schema::hasTable('locations')) {
            return;
        }

        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            // SQLite cannot modify enum/CHECK constraints in place, so rebuild the table.
            \DB::statement("CREATE TABLE locations_temp AS SELECT * FROM locations;");
            Schema::drop('locations');
            Schema::create('locations', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->enum('type', ['city', 'state', 'country', 'region']);
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->foreignId('parent_id')->nullable()->constrained('locations')->nullOnDelete();
                $table->enum('status', ['active', 'inactive'])->default('active');
                $table->string('slug')->unique()->nullable();
                $table->timestamps();
            });
            $columns = ['id', 'name', 'type', 'latitude', 'longitude', 'parent_id', 'status', 'slug', 'created_at', 'updated_at'];
            $columnsList = implode(',', $columns);
            \DB::statement("INSERT INTO locations ($columnsList) SELECT $columnsList FROM locations_temp;");
            Schema::drop('locations_temp');
        } else {
            // MySQL/MariaDB: alter the enum in place to avoid dropping a table referenced by foreign keys.
            \DB::statement("ALTER TABLE locations MODIFY COLUMN type ENUM('city', 'state', 'country', 'region') NOT NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No down migration for this quick fix
    }
};
