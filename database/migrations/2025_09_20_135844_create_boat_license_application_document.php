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
        Schema::create('boat_license_application_document', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('boat_app_id');
            $table->foreign('boat_app_id')->references('id')->on('boat_license_applications')->onDelete('cascade');
            $table->string('retirement_statement')->nullable();
            $table->string('copy_aid_document')->nullable();
            $table->string('health_status_document')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boat_license_application_document');
    }
};
