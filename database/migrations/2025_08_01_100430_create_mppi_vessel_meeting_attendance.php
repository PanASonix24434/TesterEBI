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
        Schema::create('mppi_vessel_meeting_attendance', function (Blueprint $table) {
            $table->uuid('minute_meeting_id');
            $table->uuid('user_id');
            $table->string('position');
            $table->boolean('is_present')->default(false);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('minute_meeting_id')->references('id')->on('mppi_vessel_minute_meeting')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mppi_vessel_meeting_attendance');
    }
};
