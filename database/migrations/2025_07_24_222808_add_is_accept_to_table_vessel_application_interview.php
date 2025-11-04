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
            $table->boolean('is_accept')->default(false)->after('date');
            $table->string('interview_letter')->nullable()->after('is_accept');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_license_interview', function (Blueprint $table) {
            $table->dropColumn('is_accept');
            $table->dropColumn('interview_letter');
        });
    }
};
