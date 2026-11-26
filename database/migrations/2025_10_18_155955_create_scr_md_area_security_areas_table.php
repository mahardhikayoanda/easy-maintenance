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
        Schema::create('scr_md_area_security_areas', function (Blueprint $table) {
            $table->integer('area_id');
            $table->integer('security_area_id');

            $table->index([
                'area_id',
                'security_area_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scr_md_area_security_areas');
    }
};
