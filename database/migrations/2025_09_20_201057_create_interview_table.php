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
        Schema::create('boat_license_application_interview', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('boat_app_id');
            $table->foreign('boat_app_id')->references('id')->on('boat_license_applications')->onDelete('cascade');
            $table->integer('interview_no')->nullable()->index();
            $table->enum('interview_status', ['pending', 'scheduled','interviewed', 'cancelled', 'completed', 'rejected', 'rescheduled'])->default('pending')->index();
            $table->timestamp('interview_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boat_license_application_interview');
    }
};
