<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProfilesImport;

class ProfileExcelSeeder extends Seeder
{
    private const RELATIVE_XLSX = 'app/public/dataMigration/Nelayan_Darat.xlsx';

    public function run(): void
    {
        $path = storage_path(self::RELATIVE_XLSX);

        if (! file_exists($path)) {
            $this->command?->error("❌ Excel not found: {$path}");
            return;
        }

        // Safe for big sheets
        @ini_set('memory_limit', '1024M');
        @set_time_limit(0);

        // Configure options based on your previous constants
        $poskodAsString = true;
        $defaultNoPhone = '';

        Excel::import(new ProfilesImport($poskodAsString, $defaultNoPhone), $path);

        $this->command?->info('✅ Profiles import completed (chunked).');
    }
}
