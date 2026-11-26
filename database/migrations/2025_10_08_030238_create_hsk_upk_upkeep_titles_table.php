<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hsk_upk_upkeep_titles', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->nullable();
            $table->integer('site_id');
            $table->integer('manager_id')->nullable();
            $table->integer('upkeep_recurrence_type_id');
            $table->string('title');
            $table->string('weekly_recurrence_type')->nullable();
            $table->string('site_name');
            $table->string('site_address');
            $table->date('start_date');
            $table->date('end_date');
            $table->time('time');
            $table->text('description')->nullable();
            $table->integer('datetime')->nullable();
            $table->integer('is_active')->default(1);
            $table->integer('version')->default(0);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->integer('created_at')->nullable();
            $table->integer('updated_at')->nullable();
            $table->integer('deleted_at')->nullable();

            $table->index([
                'id',
                'manager_id',
                'upkeep_recurrence_type_id',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hsk_upk_upkeep_titles');
    }
};
