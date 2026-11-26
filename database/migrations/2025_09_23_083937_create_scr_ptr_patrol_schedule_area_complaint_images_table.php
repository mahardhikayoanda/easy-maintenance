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
        Schema::create('scr_ptr_patrol_schedule_area_complaint_images', function (Blueprint $table) {
            $table->integer('patrol_schedule_area_complaint_information_id');
            $table->integer('photo_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scr_ptr_patrol_schedule_area_complaint_images');
    }
};
