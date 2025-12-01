<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vessel_change_apps', function (Blueprint $table): void {
            if (!Schema::hasColumn('vessel_change_apps', 'cetakan_pin')) {
                $table->string('cetakan_pin', 10)->nullable()->after('ssd_geran_baru');
            }
        });
    }

    public function down(): void
    {
        Schema::table('vessel_change_apps', function (Blueprint $table): void {
            if (Schema::hasColumn('vessel_change_apps', 'cetakan_pin')) {
                $table->dropColumn('cetakan_pin');
            }
        });
    }
};


