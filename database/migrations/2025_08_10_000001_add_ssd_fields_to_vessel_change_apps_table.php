<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vessel_change_apps', function (Blueprint $table): void {
            $table->string('ssd_lesen_lama')->nullable()->after('dokumen');
            $table->string('ssd_geran_lama')->nullable()->after('ssd_lesen_lama');
        });
    }

    public function down(): void
    {
        Schema::table('vessel_change_apps', function (Blueprint $table): void {
            $table->dropColumn(['ssd_lesen_lama', 'ssd_geran_lama']);
        });
    }
};


