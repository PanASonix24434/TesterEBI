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
        Schema::create('vessel_license_app_iv_result', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_license_app_id');
            $table->string('meeting_result')->nullable();
            $table->string('remarks')->nullable();
            $table->foreign('vessel_license_app_id')->references('id')->on('vessel_license_applications');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vessel_license_app_iv_result');
    }
};
