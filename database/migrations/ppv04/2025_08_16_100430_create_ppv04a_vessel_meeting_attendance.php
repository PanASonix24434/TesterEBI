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
        if (!Schema::hasTable('ppv04a_vessel_meeting_attendance')) {
            Schema::create('ppv04a_vessel_meeting_attendance', function (Blueprint $table) {
                $table->uuid('minute_meeting_id');
                $table->uuid('user_id');
                $table->string('name')->nullable();
                $table->string('position');
                $table->boolean('is_present')->default(false);

                $table->timestamps();
                $table->softDeletes();

                $table->foreign('minute_meeting_id')->references('id')->on('ppv04a_vessel_minute_meeting')->onDelete('cascade');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        } else {
            Schema::table('ppv04a_vessel_meeting_attendance', function (Blueprint $table) {
                // Ensure columns exist
                if (!Schema::hasColumn('ppv04a_vessel_meeting_attendance', 'minute_meeting_id')) {
                    $table->uuid('minute_meeting_id');
                }
                if (!Schema::hasColumn('ppv04a_vessel_meeting_attendance', 'user_id')) {
                    $table->uuid('user_id');
                }
                if (!Schema::hasColumn('ppv04a_vessel_meeting_attendance', 'position')) {
                    $table->string('position');
                }
                if (!Schema::hasColumn('ppv04a_vessel_meeting_attendance', 'is_present')) {
                    $table->boolean('is_present')->default(false);
                }

                // Add foreign keys if missing
                $table->foreign('minute_meeting_id')->references('id')->on('ppv04a_vessel_minute_meeting')->onDelete('cascade');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppv04a_vessel_meeting_attendance');
    }
};
