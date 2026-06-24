<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trek_location', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trek_id')->constrained('treks')->cascadeOnDelete();
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete();
            $table->integer('order_index')->default(0);
            $table->boolean('is_starting_point')->default(false);
            $table->boolean('is_ending_point')->default(false);
            $table->integer('stop_duration_hours')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trek_location');
    }
};
