<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ========================================
        // 1. UPDATE VESELZONAB CODES TO PPV03A/PPV03B
        // ========================================
        
        // Update VeselZonAB-BDN application type code to PPV03A
        DB::table('code_masters')
            ->where('code', 'VeselZonAB-BDN')
            ->where('type', 'MPPI')
            ->update([
                'code' => 'PPV03A',
                'name' => 'Vesel Zon A/B (Bina Dalam Negara)',
            ]);

        // Update all VeselZonAB-BDN status codes type to PPV03A
        DB::table('code_masters')
            ->where('type', 'VeselZonAB-BDN')
            ->update(['type' => 'PPV03A']);

        // Update VeselZonAB-TT application type code to PPV03B
        DB::table('code_masters')
            ->where('code', 'VeselZonAB-TT')
            ->where('type', 'MPPI')
            ->update([
                'code' => 'PPV03B',
                'name' => 'Vesel Zon A/B (Terpakai Tempatan)',
            ]);

        // Update all VeselZonAB-TT status codes type to PPV03B (if any exist)
        DB::table('code_masters')
            ->where('type', 'VeselZonAB-TT')
            ->update(['type' => 'PPV03B']);

        // ========================================
        // 2. ADD NEW VESELMPPI CODES (PPV05A/PPV05B)
        // ========================================
        
        // Get admin user ID for created_by/updated_by
        $adminUserId = DB::table('users')->where('email', 'admin@example.com')->value('id');
        if (!$adminUserId) {
            $adminUserId = DB::table('users')->orderBy('created_at')->first()->id ?? null;
        }

        // Add PPV05A application type (VeselMppi-BDN)
        DB::table('code_masters')->insert([
            'id' => \Illuminate\Support\Str::uuid(),
            'code' => 'PPV05A',
            'type' => 'MPPI',
            'name' => 'Vesel MPPI (Bina Baru Dalam Negara)',
            'order' => null,
            'is_active' => true,
            'created_by' => $adminUserId,
            'updated_by' => $adminUserId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Add PPV05B application type (VeselMppi-TT)
        DB::table('code_masters')->insert([
            'id' => \Illuminate\Support\Str::uuid(),
            'code' => 'PPV05B',
            'type' => 'MPPI',
            'name' => 'Vesel MPPI (Terpakai Tempatan)',
            'order' => null,
            'is_active' => true,
            'created_by' => $adminUserId,
            'updated_by' => $adminUserId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ========================================
        // 3. ADD STATUS CODES FOR PPV05A (Copy from PPV03A)
        // ========================================
        
        $statusCodes = [
            ['code' => '100', 'name' => 'TIDAK LULUS / TIDAK LENGKAP'],
            ['code' => '101', 'name' => 'SEMAKAN DOKUMEN'],
            ['code' => '102', 'name' => 'PENGESAHAN DOKUMEN GA'],
            ['code' => '103', 'name' => 'PENGESAHAN DITERIMA'],
            ['code' => '104', 'name' => 'CADANG TARIKH PEMERIKSAAN'],
            ['code' => '105', 'name' => 'SAH TARIKH PEMERIKSAAN'],
            ['code' => '106', 'name' => 'PEMERIKSAAN VESEL'],
            ['code' => '107', 'name' => 'SOKONGAN ULASAN'],
            ['code' => '108', 'name' => 'KEPUTUSAN'],
            ['code' => '109', 'name' => 'TARIKH 50% PEMBINAAN'],
            ['code' => '110', 'name' => 'LAPORAN 50% PEMBINAAN'],
            ['code' => '111', 'name' => 'SEMAKAN 50% PEMBINAAN'],
            ['code' => '112', 'name' => 'TARIKH 100% PEMBINAAN'],
            ['code' => '113', 'name' => 'LAPORAN 100% PEMBINAAN'],
            ['code' => '114', 'name' => 'SEMAKAN 100% PEMBINAAN'],
            ['code' => '115', 'name' => 'SOKONGAN 100% PEMBINAAN'],
            ['code' => '116', 'name' => 'SEMAKAN DAN SOKONGAN'],
            ['code' => '117', 'name' => 'MENGISI SLP'],
            ['code' => '118', 'name' => 'SEMAKAN SLP'],
            ['code' => '119', 'name' => 'PENGESAHAN SLP'],
            ['code' => '120', 'name' => 'TARIKH PEMERIKSAAN'],
            ['code' => '121', 'name' => 'CETAK KAD'],
            ['code' => '122', 'name' => 'LAPORAN PEMERIKSAAN'],
            ['code' => '123', 'name' => 'SEMAKAN LPI'],
            ['code' => '124', 'name' => 'SSD GERAN LAMA'],
            ['code' => '125', 'name' => 'TERIMA RESIT'],
            ['code' => '126', 'name' => 'SEMAKAN BAYARAN'],
            ['code' => '127', 'name' => 'Cetakan Kad oleh KDP'],
        ];

        // Insert all status codes for PPV05A
        foreach ($statusCodes as $status) {
            DB::table('code_masters')->insert([
                'id' => \Illuminate\Support\Str::uuid(),
                'code' => $status['code'],
                'type' => 'PPV05A',
                'name' => $status['name'],
                'order' => (int)$status['code'],
                'is_active' => true,
                'created_by' => $adminUserId,
                'updated_by' => $adminUserId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Note: PPV05B (VeselMppi-TT) has no status codes as confirmed by user
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert PPV03A back to VeselZonAB-BDN
        DB::table('code_masters')
            ->where('code', 'PPV03A')
            ->where('type', 'MPPI')
            ->update([
                'code' => 'VeselZonAB-BDN',
                'name' => 'Vesel MPPI (Bina Dalam Negara)',
            ]);

        DB::table('code_masters')
            ->where('type', 'PPV03A')
            ->update(['type' => 'VeselZonAB-BDN']);

        // Revert PPV03B back to VeselZonAB-TT
        DB::table('code_masters')
            ->where('code', 'PPV03B')
            ->where('type', 'MPPI')
            ->update([
                'code' => 'VeselZonAB-TT',
                'name' => 'Vesel MPPI (Terpakai Tempatan)',
            ]);

        DB::table('code_masters')
            ->where('type', 'PPV03B')
            ->update(['type' => 'VeselZonAB-TT']);

        // Delete PPV05A and PPV05B entries
        DB::table('code_masters')->where('code', 'PPV05A')->delete();
        DB::table('code_masters')->where('code', 'PPV05B')->delete();
        DB::table('code_masters')->where('type', 'PPV05A')->delete();
    }
};
