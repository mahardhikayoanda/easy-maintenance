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
        Schema::create('scr_gb_visitor_cards', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->integer('site_id');
            $table->string('card_number');
            $table->string('card_type')->comment('visitor','contractor');
            $table->integer('download_count')->default(0);
            $table->string('qr_string')->unique();
            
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
            ]);

            $table->unique(['site_id', 'card_type', 'card_number']);            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scr_gb_visitor_cards');
    }
};
