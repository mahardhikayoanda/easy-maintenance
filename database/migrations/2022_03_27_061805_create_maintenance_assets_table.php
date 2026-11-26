<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaintenanceAssetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_assets', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->nullable();
            $table->integer('maintenance_schedule_id');
            $table->integer('site_asset_id');
            $table->integer('technician_id')->unsigned()->nullable();
            $table->integer('maintenance_asset_status_id')->default(1);
            $table->boolean('is_ganti_sparepart')->default(0);
            $table->text('remark')->nullable();
            $table->text('pending_remark')->nullable();
            $table->text('reject_remark')->nullable();
            $table->text('asset_location')->nullable();
            $table->integer('start_at')->nullable();
            $table->integer('finish_at')->nullable();
            $table->integer('approved_at')->nullable();
            $table->integer('rejected_at')->nullable();
            $table->integer('approved_by')->nullable();
            $table->integer('rejected_by')->nullable();
            $table->boolean('is_verified')->default(true);
            $table->integer('is_active')->default(1);
            $table->integer('version')->default(0);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->integer('created_at')->nullable();
            $table->integer('updated_at')->nullable();
            $table->integer('deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('maintenance_assets');
    }
}
