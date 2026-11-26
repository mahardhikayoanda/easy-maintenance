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
        Schema::create('hsk_upk_upkeep_schedule_areas', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->nullable();
            $table->integer('upkeep_schedule_id');
            $table->integer('area_id');
            $table->integer('area_location_id');
            $table->integer('housekeeping_id')->nullable();
            $table->integer('check_up_template_id');
            $table->integer('status')->default(1)->comment('1:Baru;2:Berjalan;3:Approval;4:Tunda;5:Selesai');
            $table->text('remark')->nullable();
            $table->text('pending_remark')->nullable();
            $table->text('reject_remark')->nullable();
            $table->integer('start_at')->nullable();
            $table->integer('finish_at')->nullable();
            $table->integer('approved_at')->nullable();
            $table->integer('rejected_at')->nullable();
            $table->integer('approved_by')->nullable();
            $table->integer('rejected_by')->nullable();
            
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
                'upkeep_schedule_id',
                'area_id',
                'area_location_id',
                'check_up_template_id',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hsk_upk_upkeep_schedule_areas');
    }
};
