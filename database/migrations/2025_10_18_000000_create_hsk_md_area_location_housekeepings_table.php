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
        Schema::create('hsk_md_area_location_housekeepings', function (Blueprint $table) {
            $table->integer('housekeeping_id');
            $table->integer('area_location_id');

            $table->index([
                'housekeeping_id',
                'area_location_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hsk_md_area_location_housekeepings');
    }
};
