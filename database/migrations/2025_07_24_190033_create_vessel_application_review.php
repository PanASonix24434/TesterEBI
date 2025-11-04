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
        Schema::create('vessel_application_review', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_license_app_id');
            $table->uuid('user_id');
            $table->boolean('is_doc_complete')->default(false);
            $table->string('review')->nullable();
            $table->foreign('vessel_license_app_id')->references('id')->on('vessel_license_applications')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vessel_application_review');
    }
};
