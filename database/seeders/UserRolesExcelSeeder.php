<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UserRolesImport;

class UserRolesExcelSeeder extends Seeder
{
    private const RELATIVE_XLSX = 'app/public/dataMigration/Nelayan_Darat.csv';

    // fixed role for all imported users
    private const ROLE_ID = '231bbfe1-c9aa-45e9-9fa8-524885b2834f';

    // fixed user_type for all imported users (put your real id/code here)
    private const USER_TYPE_ID = '14e4ccb2-dde2-4c90-b313-05629d2a2e55';

    public function run(): void
    {
        $path = storage_path(self::RELATIVE_XLSX);

        if (! file_exists($path)) {
            $this->command?->error("❌ Excel file not found: {$path}");
            return;
        }

        @ini_set('memory_limit', '1024M');
        @set_time_limit(0);

        Excel::import(
            new UserRolesImport(self::ROLE_ID, self::USER_TYPE_ID),
            $path
        );

        $this->command?->info('✅ Role + user_type import completed (chunked).');
    }
}
