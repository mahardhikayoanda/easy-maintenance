<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiteAssetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('site_assets', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->nullable();
            $table->integer('site_id');
            $table->integer('asset_brand_id');
            $table->integer('asset_category_id');
            $table->integer('asset_sub_category_id')->nullable();
            $table->integer('handling_type_template_id')->default(-99)->comment('custom:-98,by_sub_category:-99');
            $table->string('asset_type');
            $table->string('name');
            $table->string('code')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('capacity')->nullable();
            $table->string('qr_string');
            $table->text('description')->nullable();
            $table->text('asset_location')->nullable();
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
        Schema::dropIfExists('site_assets');
    }
}
