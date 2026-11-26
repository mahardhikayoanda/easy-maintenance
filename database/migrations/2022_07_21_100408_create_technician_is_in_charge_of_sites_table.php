<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTechnicianIsInChargeOfSitesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('technician_is_in_charge_of_sites', function (Blueprint $table) {
            $table->integer('technician_id');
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
        Schema::dropIfExists('technician_is_in_charge_of_sites');
    }
}
