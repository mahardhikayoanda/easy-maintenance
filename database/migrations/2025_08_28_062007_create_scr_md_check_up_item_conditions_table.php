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
        Schema::create('scr_md_check_up_item_conditions', function (Blueprint $table) {
            $table->integer('check_up_item_id');
            $table->string('condition');
            $table->integer('index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scr_md_check_up_item_conditions');
    }
};
