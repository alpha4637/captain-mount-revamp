<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('treks', function (Blueprint $table) {
            if (!Schema::hasColumn('treks', 'youtube_iframes')) {
                $table->json('youtube_iframes')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('treks', function (Blueprint $table) {
            if (Schema::hasColumn('treks', 'youtube_iframes')) {
                $table->dropColumn('youtube_iframes');
            }
        });
    }
};
