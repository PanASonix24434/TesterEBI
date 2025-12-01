<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vessel_change_apps', function (Blueprint $table): void {
            $table->boolean('pengesahan_bayaran')->nullable()->after('resit_items');
            $table->string('ssd_lesen_baru')->nullable()->after('pengesahan_bayaran');
            $table->string('ssd_geran_baru')->nullable()->after('ssd_lesen_baru');
            $table->string('cetakan_pin')->nullable()->after('ssd_geran_baru');
            $table->string('ssd_kad_nelayan_baru')->nullable()->after('cetakan_pin');
        });
    }

    public function down(): void
    {
        Schema::table('vessel_change_apps', function (Blueprint $table): void {
            $table->dropColumn([
                'pengesahan_bayaran',
                'ssd_lesen_baru',
                'ssd_geran_baru',
                'cetakan_pin',
                'ssd_kad_nelayan_baru',
            ]);
        });
    }
};


