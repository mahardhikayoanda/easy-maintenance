<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAttendancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->integer('user_id');
            $table->integer('absent_schedule');
            $table->integer('selfie_in_id')->nullable();
            $table->integer('absent_in')->nullable();
            $table->string('timezone_in')->default("+00:00");
            $table->string('lat_in')->nullable();
            $table->string('lng_in')->nullable();
            $table->text('current_location_in')->nullable();
            $table->integer('selfie_out_id')->nullable();
            $table->integer('absent_out')->nullable();
            $table->string('timezone_out')->default("+00:00");
            $table->string('lat_out')->nullable();
            $table->string('lng_out')->nullable();
            $table->text('current_location_out')->nullable();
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
        Schema::dropIfExists('attendances');
    }
}
