<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaintenanceSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maintenance_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->nullable();
            $table->integer('site_id');
            $table->integer('manager_id')->nullable();
            $table->integer('maintenance_title_id');
            $table->integer('maintenance_type_id');
            $table->string('maintenance_no');
            $table->string('site_name');
            $table->string('site_address');
            $table->integer('datetime')->nullable();
            $table->integer('status')->default(1)->comment('1:Baru;2:Berjalan;3:Approval;4:Tunda;5:Selesai');
            $table->boolean('is_verified')->default(true);
            $table->boolean('is_pending')->default(false);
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
        Schema::dropIfExists('maintenance_schedules');
    }
}

