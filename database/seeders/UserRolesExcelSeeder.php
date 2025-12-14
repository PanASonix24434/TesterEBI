<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UserRolesImport;

class UserRolesExcelSeeder extends Seeder
{
    private const RELATIVE_XLSX = 'app/public/dataMigration/Nelayan_Darat.xlsx';

    // Set your target role_id here
    private const ROLE_ID = '231bbfe1-c9aa-45e9-9fa8-524885b2834f';

    public function run(): void
    {
        $path = storage_path(self::RELATIVE_XLSX);

        if (! file_exists($path)) {
            $this->command?->error("❌ Excel file not found: {$path}");
            return;
        }

        // Safer limits for big sheets
        @ini_set('memory_limit', '1024M');
        @set_time_limit(0);

        Excel::import(new UserRolesImport(self::ROLE_ID), $path);

        $this->command?->info('✅ Role linking import completed (chunked).');
    }
}
