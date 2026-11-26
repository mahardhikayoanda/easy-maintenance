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
        Schema::create('scr_ptr_security_on_area_patrols', function (Blueprint $table) {
            $table->integer('patrol_schedule_area_id');
            $table->integer('security_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scr_ptr_security_on_area_patrols');
    }
};
