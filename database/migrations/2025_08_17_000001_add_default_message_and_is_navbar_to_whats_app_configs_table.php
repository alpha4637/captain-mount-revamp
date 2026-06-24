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
        Schema::table('whats_app_configs', function (Blueprint $table) {
            if (! Schema::hasColumn('whats_app_configs', 'default_message')) {
                $table->text('default_message')->nullable()->after('phone_number');
            }
            if (! Schema::hasColumn('whats_app_configs', 'is_navbar')) {
                $table->boolean('is_navbar')->default(false)->after('is_active');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('whats_app_configs', function (Blueprint $table) {
            $table->dropColumn(['default_message', 'is_navbar']);
        });
    }
};
