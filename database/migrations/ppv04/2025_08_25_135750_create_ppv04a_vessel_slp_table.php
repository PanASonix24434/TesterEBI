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
        Schema::create('ppv04a_vessel_slp', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('application_id')->nullable();

            $table->boolean('need_slp')->default(false);
            $table->string('activity_name')->nullable();
            $table->string('place_from')->nullable();
            $table->string('place_to')->nullable();

            $table->uuid('created_by')->nullable();
        
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('application_id')->references('id')->on('ppv04a_vessel_application')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04a_vessel_slp');
    }
};
