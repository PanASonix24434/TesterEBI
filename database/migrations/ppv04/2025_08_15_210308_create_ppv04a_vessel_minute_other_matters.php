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
        Schema::create('ppv04a_vessel_minute_other_matters', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('minute_meeting_id');

            $table->string('issue');
            $table->string('action');
            
            $table->string('created_by');
            $table->string('updated_by');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('minute_meeting_id')->references('id')->on('ppv04a_vessel_minute_meeting')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04a_vessel_minute_other_matters');
    }
};
