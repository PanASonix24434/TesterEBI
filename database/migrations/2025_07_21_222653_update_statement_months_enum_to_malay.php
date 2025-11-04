<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE vessel_license_banks 
            MODIFY statement_month_1 ENUM(
                'Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun',
                'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember'
            ) NULL");

        DB::statement("ALTER TABLE vessel_license_banks 
            MODIFY statement_month_2 ENUM(
                'Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun',
                'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember'
            ) NULL");

        DB::statement("ALTER TABLE vessel_license_banks 
            MODIFY statement_month_3 ENUM(
                'Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun',
                'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember'
            ) NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE vessel_license_banks 
            MODIFY statement_month_1 ENUM(
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ) NULL");

        DB::statement("ALTER TABLE vessel_license_banks 
            MODIFY statement_month_2 ENUM(
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ) NULL");

        DB::statement("ALTER TABLE vessel_license_banks 
            MODIFY statement_month_3 ENUM(
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ) NULL");
    }
};
