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
        Schema::create('ppv04a_vessel_minute_meeting', function (Blueprint $table) {

            $table->uuid('id')->primary();
            $table->uuid('application_id');

            $table->string('meeting_title');
            $table->date('meeting_date');
            $table->time('meeting_time');
            $table->string('meeting_location')->nullable();

            $table->string('chairperson_name');
            $table->string('secretary_name');
            $table->string('reference_number');

            $table->string('attendance');
            $table->string('absentees')->nullable();

            $table->string('created_by');
            $table->string('updated_by');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('application_id')->references('id')->on('ppv04a_vessel_application')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04a_vessel_minute_meeting');
    }
};
