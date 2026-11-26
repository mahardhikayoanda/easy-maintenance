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
        Schema::create('scr_gb_visitors', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->integer('visitor_card_id');
            $table->integer('photo_in_id')->nullable();
            $table->integer('photo_out_id')->nullable();
            $table->integer('guest_identity_card_id');
            $table->string('guest_name');
            $table->string('phone_number');
            $table->string('company');
            $table->string('meeting_with');
            $table->string('division');
            $table->text('purpose');
            $table->boolean('appointment');
            $table->string('visitor_card_number');
            $table->date('visit_date');
            $table->integer('check_in_at');
            $table->integer('check_in_by');
            $table->integer('check_out_at')->nullable();
            $table->integer('check_out_by')->nullable();
            $table->string('status')->comment('check_in','check_out');
            $table->text('notes')->nullable();
            $table->integer('timezone')->default(0);
            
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
                'visitor_card_id',
                'photo_in_id',
                'photo_out_id',
                'guest_identity_card_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scr_gb_visitors');
    }
};