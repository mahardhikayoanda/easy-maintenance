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
        Schema::create('hsk_md_area_housekeeping_areas', function (Blueprint $table) {
            $table->integer('area_id');
            $table->integer('housekeeping_area_id');

            $table->index([
                'area_id',
                'housekeeping_area_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hsk_md_area_housekeeping_areas');
    }
};
