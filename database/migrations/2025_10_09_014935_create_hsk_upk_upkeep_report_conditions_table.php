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
        Schema::create('hsk_upk_upkeep_report_conditions', function (Blueprint $table) {
            $table->integer('upkeep_schedule_area_report_id');
            $table->string('condition');
            $table->boolean('is_checked')->default(false);
            $table->integer('index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hsk_upk_upkeep_report_conditions');
    }
};
