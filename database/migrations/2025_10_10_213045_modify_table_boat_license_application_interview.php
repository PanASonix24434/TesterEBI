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
          $table->boolean('is_confirm')->nullable()->after('interview_status');
          $table->text('remarks')->nullable()->after('is_confirm');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('boat_license_application_interview', function (Blueprint $table) {
            $table->dropColumn('is_confirm');
            $table->dropColumn('remarks');
        });
    }
};
