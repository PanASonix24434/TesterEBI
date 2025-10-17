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
        Schema::create('mppi_vessel_extra_file', function (Blueprint $table) {
            $table->uuid('application_id');
            $table->string('file_path');
            $table->string('file_name');
            

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('application_id')->references('id')->on('mppi_vessel_application')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mppi_vessel_extra_file');
    }
};
