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
        Schema::table('boat_license_application_interview', function (Blueprint $table) {
            $table->boolean('is_accepted')->nullable()->after('is_confirm');
            $table->text('reject_reason')->nullable()->after('is_accepted');
            $table->dateTime('reschedule_date')->nullable()->after('reject_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('boat_license_application_interview', function (Blueprint $table) {
            $table->dropColumn(['is_accepted', 'reject_reason', 'reschedule_date']);
        });
    }
};
