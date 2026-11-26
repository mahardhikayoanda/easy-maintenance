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
        Schema::create('hsk_upk_upkeep_schedule_area_reports', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->nullable();
            $table->integer('upkeep_schedule_area_id');
            $table->integer('check_up_item_id');
            $table->string('title');
            $table->string('code')->nullable();
            $table->text('description')->nullable();
            $table->text('remark')->nullable();
            
            $table->integer('is_active')->default(1);
            $table->integer('version')->default(0);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->integer('created_at')->nullable();
            $table->integer('updated_at')->nullable();
            $table->integer('deleted_at')->nullable();

            $table->index([
                'id',
                'upkeep_schedule_area_id',
                'check_up_item_id',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hsk_upk_upkeep_schedule_area_reports');
    }
};
