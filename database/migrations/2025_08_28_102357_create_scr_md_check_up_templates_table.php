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
        Schema::create('scr_md_check_up_templates', function (Blueprint $table) {
            $table->id();
            $table->string('uuid');

            $table->integer('site_id');
            $table->integer('area_location_id');
            $table->integer('area_id');
            $table->string('name');
            $table->string('code');
            $table->text('description')->nullable();
            $table->string('status');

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
                'site_id',
                'area_location_id',
                'area_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scr_md_check_up_templates');
    }
};
