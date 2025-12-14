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
        Schema::table('vessel_license_vessels', function (Blueprint $table) {
            $table->boolean('is_accepted')->after('remarks')->nullable();
            $table->string('accept_remarks')->after('is_accepted')->nullable();
        });
        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->boolean('is_accepted')->after('application_date')->nullable();
            $table->string('accept_remarks')->after('is_accepted')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_vessels', function (Blueprint $table) {
            $table->dropColumn('is_accepted');
            $table->dropColumn('accept_remarks');
        });
        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->dropColumn('is_accepted');
            $table->dropColumn('accept_remarks');
        });
    }
};
