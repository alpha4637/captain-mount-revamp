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
        Schema::create('whats_app_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trek_id')->constrained('treks')->cascadeOnDelete();
            $table->string('phone_number');
            $table->string('custom_message')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    Schema::dropIfExists('whats_app_configs');
    }
};
