<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UsersImport;

class UserExcelSeeder extends Seeder
{
    // Keep the relative path readable; resolve it with storage_path()
    private const RELATIVE_EXCEL_PATH = 'app/public/dataMigration/Nelayan_Darat.xlsx';

    public function run(): void
    {
        $path = storage_path(self::RELATIVE_EXCEL_PATH);

        if (! file_exists($path)) {
            $this->command?->error("❌ Excel file not found: {$path}");
            return;
        }

        // Defensive limits for large sheets when running via CLI
        @ini_set('memory_limit', '1024M');
        @set_time_limit(0);

        // Streamed, memory-safe import (requires App\Imports\UsersImport)
        Excel::import(new UsersImport, $path);

        $this->command?->info('✅ User import completed (chunked import via UsersImport).');
    }
}
