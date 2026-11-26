<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaintenanceAssetHandlingTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_asset_handling_types', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->nullable();
            $table->integer('asset_category_id')->nullable();
            $table->integer('asset_sub_category_id')->nullable();
            $table->string('name');
            $table->string('unit_of_measure')->nullable();
            $table->string('code')->nullable();
            $table->string('description')->nullable();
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
        Schema::dropIfExists('maintenance_asset_handling_types');
    }
}
