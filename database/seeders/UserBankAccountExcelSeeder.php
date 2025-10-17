<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UserBankAccountImport;

class UserBankAccountExcelSeeder extends Seeder
{
    public function run(): void
    {
        // Safer limits for big sheets
        @ini_set('memory_limit', '1024M');
        @set_time_limit(0);

        $filePath = storage_path('app/public/dataMigration/Nelayan_Darat_Penerima_Elaun.xlsx');

        if (!file_exists($filePath)) {
            $this->command->error("❌ Excel file not found at: {$filePath}");
            return;
        }

        try {
            Excel::import(new UserBankAccountImport, $filePath);
            $this->command->info("✅ User bank accounts imported successfully from Excel! (chunked)");
        } catch (\Throwable $e) {
            $this->command->error("❌ Import failed: " . $e->getMessage());
        }
    }
}
