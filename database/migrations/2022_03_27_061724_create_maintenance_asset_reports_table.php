<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaintenanceAssetReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_asset_reports', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->nullable();
            $table->integer('maintenance_asset_id');
            $table->integer('maintenance_asset_handling_type_id');
            $table->integer('row_index')->nullable();
            $table->text('remark_before_maintenance')->nullable();
            $table->text('remark_after_maintenance')->nullable();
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
        Schema::dropIfExists('maintenance_asset_reports');
    }
}
