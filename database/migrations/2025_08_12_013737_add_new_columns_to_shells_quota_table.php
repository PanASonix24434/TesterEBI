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
        Schema::table('shells_quota', function (Blueprint $table) {
            $table->date('license_start_date')->nullable()->after('ref_no');
            $table->date('license_end_date')->nullable()->after('license_start_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shells_quota', function (Blueprint $table) {
            $table->dropColumn('license_start_date');
            $table->dropColumn('license_end_date');
        });
    }
};
