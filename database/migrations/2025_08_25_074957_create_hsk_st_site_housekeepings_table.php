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
        Schema::create('hsk_st_site_housekeepings', function (Blueprint $table) {
            $table->integer('site_id');
            $table->integer('housekeeping_id');
            $table->boolean('is_receive_whatsapp_notifications')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hsk_st_site_housekeepings');
    }
};
