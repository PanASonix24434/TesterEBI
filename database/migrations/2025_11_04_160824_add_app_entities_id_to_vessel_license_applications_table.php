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
        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->uuid('app_entities_id')->nullable();
            $table->foreign('app_entities_id')->references('id')->on('entities');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->dropForeign(['app_entities_id']);
            $table->dropColumn('app_entities_id');
        });
    }
};
