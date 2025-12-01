<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vessel_change_apps', function (Blueprint $table): void {
            $table->string('resit_no')->nullable()->after('ssd_geran_lama');
            $table->string('resit_file')->nullable()->after('resit_no');
            $table->json('resit_items')->nullable()->after('resit_file');
        });
    }

    public function down(): void
    {
        Schema::table('vessel_change_apps', function (Blueprint $table): void {
            $table->dropColumn(['resit_no', 'resit_file', 'resit_items']);
        });
    }
};


