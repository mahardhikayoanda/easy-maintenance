<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncidentReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('incident_reports', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->integer('technician_id');
            $table->unsignedInteger('manager_id')->nullable();
            $table->integer('site_asset_id');
            $table->integer('datetime');
            $table->text('incident');
            $table->text('caused');
            $table->text('source_of_problem');
            $table->text('follow_up');
            $table->text('remark');
            $table->boolean('is_approve')->default(0);
            $table->unsignedInteger('approved_at')->nullable();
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
        Schema::dropIfExists('incident_reports');
    }
}
