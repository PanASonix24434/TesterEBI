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
        // ADD STATUS CODES FOR PPV03B (Copy from PPV03A)
        // ========================================
        
        // Get admin user ID for created_by/updated_by
        $adminUserId = DB::table('users')->where('email', 'admin@example.com')->value('id');
        if (!$adminUserId) {
            $adminUserId = DB::table('users')->orderBy('created_at')->first()->id ?? null;
        }

        // Ensure PPV03B application type exists
        $ppv03bExists = DB::table('code_masters')
            ->where('code', 'PPV03B')
            ->where('type', 'MPPI')
            ->exists();

        if (!$ppv03bExists) {
            DB::table('code_masters')->insert([
                'id' => \Illuminate\Support\Str::uuid(),
                'code' => 'PPV03B',
                'type' => 'MPPI',
                'name' => 'Vesel Zon A/B (Terpakai Tempatan)',
                'order' => null,
                'is_active' => true,
                'created_by' => $adminUserId,
                'updated_by' => $adminUserId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Status codes for PPV03B (same as PPV03A)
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

        // Insert all status codes for PPV03B (only if they don't exist)
        foreach ($statusCodes as $status) {
            $exists = DB::table('code_masters')
                ->where('code', $status['code'])
                ->where('type', 'PPV03B')
                ->exists();

            if (!$exists) {
                DB::table('code_masters')->insert([
                    'id' => \Illuminate\Support\Str::uuid(),
                    'code' => $status['code'],
                    'type' => 'PPV03B',
                    'name' => $status['name'],
                    'order' => (int)$status['code'],
                    'is_active' => true,
                    'created_by' => $adminUserId,
                    'updated_by' => $adminUserId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Delete all PPV03B status codes
        DB::table('code_masters')
            ->where('type', 'PPV03B')
            ->where('code', '!=', 'PPV03B') // Don't delete the application type itself
            ->delete();

        // Optionally delete PPV03B application type (uncomment if needed)
        // DB::table('code_masters')
        //     ->where('code', 'PPV03B')
        //     ->where('type', 'MPPI')
        //     ->delete();
    }
};
