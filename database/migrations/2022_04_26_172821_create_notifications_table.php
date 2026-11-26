<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationsTable extends Migration
{
    /**
    * Run the migrations.
    *
    * @return void
    */
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->nullable();
            $table->integer('user_id');
            $table->integer('source_id')->comment('1:new_maintenance,2:new_complaint');
            $table->integer('notification_type_id')->default(-99)->comment('1:new_maintenance,2:new_complaint,3:info');
            $table->string('title');
            $table->string('code')->nullable();
            $table->text('text')->nullable();
            $table->text('data')->nullable();
            $table->text('url')->nullable();
            $table->boolean('is_pending')->default(false);
            $table->integer('is_read')->default(0);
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
        Schema::dropIfExists('notifications');
    }
}
