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
        if (!Schema::hasColumn('vessel_license_application_trails', 'review')) {
            Schema::table('vessel_license_application_trails', function (Blueprint $table) {
                $table->string('review')->nullable()->after('action');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_application_trails', function (Blueprint $table) {
            $table->dropColumn('review');
        });
    }
};
