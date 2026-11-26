<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminIsInChargeOfSitesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admin_is_in_charge_of_sites', function (Blueprint $table) {
            $table->integer('admin_id');
            $table->integer('site_id');
            $table->integer('is_receive_whatsapp_notifications')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admin_is_in_charge_of_sites');
    }
}
