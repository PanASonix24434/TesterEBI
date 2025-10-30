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
        if (!Schema::hasTable('ppv04a_vessel_meeting_attendance') || !Schema::hasColumn('ppv04a_vessel_meeting_attendance', 'user_id')) {
            return;
        }

        Schema::table('ppv04a_vessel_meeting_attendance', function (Blueprint $table) {
            try {
                $table->dropForeign(['user_id']);
            } catch (\Throwable $e) {
                // The foreign key might already be missing; ignore the exception.
            }
        });

        Schema::table('ppv04a_vessel_meeting_attendance', function (Blueprint $table) {
            $table->uuid('user_id')->nullable()->change();
        });

        Schema::table('ppv04a_vessel_meeting_attendance', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('ppv04a_vessel_meeting_attendance') || !Schema::hasColumn('ppv04a_vessel_meeting_attendance', 'user_id')) {
            return;
        }

        Schema::table('ppv04a_vessel_meeting_attendance', function (Blueprint $table) {
            try {
                $table->dropForeign(['user_id']);
            } catch (\Throwable $e) {
                // Ignore if the constraint does not exist.
            }
        });

        Schema::table('ppv04a_vessel_meeting_attendance', function (Blueprint $table) {
            $table->uuid('user_id')->nullable(false)->change();
        });

        Schema::table('ppv04a_vessel_meeting_attendance', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }
};
