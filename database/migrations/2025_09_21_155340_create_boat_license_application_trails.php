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
        Schema::create('boat_license_application_trails', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('boat_app_id');
            $table->uuid('user_id');
            $table->string('action');
            $table->string('review')->nullable();
            $table->foreign('boat_app_id')->references('id')->on('boat_license_applications')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boat_license_application_trails');
    }
};
