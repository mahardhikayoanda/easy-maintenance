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
        Schema::create('hsk_ir_incident_reports', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->integer('housekeeper_id');
            $table->unsignedInteger('manager_id')->nullable();
            $table->integer('hsk_md_area_id');
            $table->integer('hsk_md_area_location_id');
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

            $table->index([
                'id',
                'housekeeper_id',
                'manager_id',
                'hsk_md_area_id',
                'hsk_md_area_location_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hsk_ir_incident_reports');
    }
};
