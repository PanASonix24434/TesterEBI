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
        Schema::table('mppi_vessel_application', function (Blueprint $table) {
            // For example, to add a nullable string 'status' column after 'mesyuarat_type_id'
            $table->string('status', 50)->nullable()->after('deleted_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mppi_vessel_application', function (Blueprint $table) {
            //
        });
    }
};
