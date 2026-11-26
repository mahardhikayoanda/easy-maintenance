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
        Schema::create('hsk_upk_upkeep_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->nullable();
            $table->integer('site_id');
            $table->integer('manager_id')->nullable();
            $table->integer('upkeep_title_id')->nullable();
            $table->integer('upkeep_type_id');
            $table->string('upkeep_no');
            $table->integer('datetime')->nullable();
            $table->integer('start_datetime')->nullable();
            $table->integer('end_datetime')->nullable();
            $table->integer('status')->default(1)->comment('1:Baru;2:Berjalan;3:Approval;4:Tunda;5:Selesai');
            $table->boolean('is_verified')->default(true);
            $table->text('reject_remark')->nullable();
            $table->integer('approved_by')->nullable();
            $table->integer('rejected_by')->nullable();
            $table->integer('approved_at')->nullable();
            $table->integer('rejected_at')->nullable();
            
            $table->boolean('is_pending')->default(false);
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
                'manager_id',
                'site_id',
                'upkeep_title_id',
                'upkeep_type_id',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hsk_upk_upkeep_schedules');
    }
};
