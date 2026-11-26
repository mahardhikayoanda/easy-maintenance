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
        Schema::create('hsk_cmp_complaints', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();

            $table->integer('manager_id')->nullable();
            $table->integer('area_id');
            $table->integer('area_location_id');
            $table->integer('upkeep_schedule_id')->nullable();
            $table->integer('status')->default(1)->comment('1:pending,2:waiting approval,3:accept,4:reject');
            $table->integer('datetime');
            $table->string('complaint_number');
            $table->string('applicant_name');
            $table->string('applicant_phone_number');
            $table->text('problem_detail');
            $table->text('special_request')->nullable();
            $table->string('lat')->nullable();
            $table->string('lng')->nullable();
            $table->integer('source')->comment('1:internal;2:external')->default(1);

            $table->integer('is_active')->default(1);
            $table->integer('version')->default(0);
            $table->integer('accepted_at')->nullable();
            $table->integer('rejected_at')->nullable();
            $table->text('reject_reason')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->integer('created_at')->nullable();
            $table->integer('updated_at')->nullable();
            $table->integer('deleted_at')->nullable();

            $table->index([
                'id',
                'manager_id',
                'area_id',
                'area_location_id',
                'upkeep_schedule_id',
            ]);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hsk_cmp_complaints');
    }
};
