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
        Schema::table('boat_license_applications', function (Blueprint $table) {
            $table->string('mailing_addr_1', 255)->nullable()->after('owner_state');
            $table->string('mailing_addr_2', 255)->nullable()->after('mailing_addr_1');
            $table->string('mailing_postcode', 10)->nullable()->after('mailing_addr_2');
            $table->string('mailing_district', 100)->nullable()->after('mailing_postcode');
            $table->string('mailing_state', 100)->nullable()->after('mailing_district');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('boat_license_applications', function (Blueprint $table) {
            $table->dropColumn([
                'mailing_addr_1',
                'mailing_addr_2',
                'mailing_postcode',
                'mailing_district',
                'mailing_state',
            ]);
        });
    }
};
