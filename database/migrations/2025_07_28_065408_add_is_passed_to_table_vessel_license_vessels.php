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
            $table->boolean('is_passed')->after('engine_no')->nullable();
            $table->string('remarks')->after('is_passed')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_vessels', function (Blueprint $table) {
            $table->dropColumn('is_passed');
            $table->dropColumn('remarks');
        });
    }
};
