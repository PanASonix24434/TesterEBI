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
        Schema::create('landing_activity_species', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('landing_info_activity_id');
            $table->foreign('landing_info_activity_id')->references('id')->on('landing_info_activities');

            $table->string('species_id');
            $table->foreign('species_id')->references('id')->on('species');
            // $table->integer('weight_type')->nullable(); //1 - kg, 2 - biji
            $table->float('weight');
            $table->float('price_per_weight');

            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landing_info_activities');
    }
};
