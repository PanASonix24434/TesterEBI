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
        Schema::table('vessel_license_interview', function (Blueprint $table) {
            $table->string('reason')->nullable()->after('interview_letter');
            $table->boolean('is_confirm')->nullable()->after('reason');
            $table->string('confirm_remarks')->nullable()->after('is_confirm');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_interview', function (Blueprint $table) {
            $table->dropColumn('reason');
            $table->dropColumn('is_confirm');
            $table->dropColumn('confirm_remarks');
        });
    }
};
