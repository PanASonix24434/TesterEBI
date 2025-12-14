<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // $adminUserId = DB::table('users')
        //     ->where('email', 'admin@example.com')
        //     ->value('id');

        // if (!$adminUserId) {
        //     $adminUserId = DB::table('users')
        //         ->orderBy('created_at')
        //         ->value('id');
        // }

        // if (!$adminUserId) {
        //     throw new \RuntimeException('Unable to resolve admin user for CodeMaster seeding.');
        // }

        // $now = now();

        // $applicationType = DB::table('code_masters')
        //     ->where('code', 'PPV05B')
        //     ->where('type', 'MPPI')
        //     ->first();

        // if ($applicationType) {
        //     DB::table('code_masters')
        //         ->where('id', $applicationType->id)
        //         ->update([
        //             'name' => 'Vesel MPPI (Terpakai Tempatan)',
        //             'order' => null,
        //             'is_active' => true,
        //             'updated_by' => $adminUserId,
        //             'updated_at' => $now,
        //         ]);
        // } else {
        //     DB::table('code_masters')->insert([
        //         'id' => Str::uuid(),
        //         'code' => 'PPV05B',
        //         'type' => 'MPPI',
        //         'name' => 'Vesel MPPI (Terpakai Tempatan)',
        //         'order' => null,
        //         'is_active' => true,
        //         'created_by' => $adminUserId,
        //         'updated_by' => $adminUserId,
        //         'created_at' => $now,
        //         'updated_at' => $now,
        //     ]);
        // }

        // $statusRows = [
        //     ['code' => '100', 'name' => 'Permohonan Tidak Lengkap / Ditolak'],
        //     ['code' => '101', 'name' => 'Permohonan Diterima'],
        //     ['code' => '102', 'name' => 'Semakan Dokumen Berjaya'],
        //     ['code' => '104', 'name' => 'Tarikh Kick-off Diterima'],
        //     ['code' => '105', 'name' => 'Surat Kick-off Dihantar'],
        //     ['code' => '106', 'name' => 'Minit Mesyuarat Disediakan'],
        //     ['code' => '107', 'name' => 'Semakan Minit Berjaya'],
        //     ['code' => '108', 'name' => 'Minit Mesyuarat Disahkan'],
        //     ['code' => '109', 'name' => 'Tarikh Mesyuarat 50% Diterima'],
        //     ['code' => '110', 'name' => 'Surat 50% Pembinaan Dihantar'],
        //     ['code' => '111', 'name' => 'Semakan 50% Pembinaan'],
        //     ['code' => '112', 'name' => 'Tarikh Mesyuarat 100% Diterima'],
        //     ['code' => '113', 'name' => 'Laporan 100% Pembinaan'],
        //     ['code' => '114', 'name' => 'Semakan Laporan 100%'],
        //     ['code' => '115', 'name' => 'Semakan & Sokongan Keputusan'],
        //     ['code' => '116', 'name' => 'Keputusan Diluluskan'],
        //     ['code' => '117', 'name' => 'Surat Keputusan Dihantar'],
        //     ['code' => '118', 'name' => 'Aktiviti SLP Didaftarkan'],
        //     ['code' => '119', 'name' => 'Aktiviti SLP Disahkan'],
        //     ['code' => '120', 'name' => 'Tarikh Pemeriksaan Diterima'],
        //     ['code' => '121', 'name' => 'Surat Pemeriksaan Vesel Dihantar'],
        //     ['code' => '122', 'name' => 'Borang LPI Disimpan'],
        //     ['code' => '123', 'name' => 'Semakan LPI Berjaya'],
        //     ['code' => '124', 'name' => 'Maklumat SSD Lama Diterima'],
        //     ['code' => '125', 'name' => 'Terimaan Bayaran Berjaya'],
        //     ['code' => '126', 'name' => 'Semakan Pembayaran'],
        //     ['code' => '127', 'name' => 'Kad Telah Dicetak'],
        // ];

        // foreach ($statusRows as $row) {
        //     $existingStatus = DB::table('code_masters')
        //         ->where('code', $row['code'])
        //         ->where('type', 'PPV05B')
        //         ->first();

        //     if ($existingStatus) {
        //         DB::table('code_masters')
        //             ->where('id', $existingStatus->id)
        //             ->update([
        //                 'name' => $row['name'],
        //                 'order' => (int) $row['code'],
        //                 'is_active' => true,
        //                 'updated_by' => $adminUserId,
        //                 'updated_at' => $now,
        //             ]);
        //     } else {
        //         DB::table('code_masters')->insert([
        //             'id' => Str::uuid(),
        //             'code' => $row['code'],
        //             'type' => 'PPV05B',
        //             'name' => $row['name'],
        //             'order' => (int) $row['code'],
        //             'is_active' => true,
        //             'created_by' => $adminUserId,
        //             'updated_by' => $adminUserId,
        //             'created_at' => $now,
        //             'updated_at' => $now,
        //         ]);
        //     }
        // }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('code_masters')
            ->where('type', 'PPV05B')
            ->whereIn('code', [
                '100', '101', '102', '104', '105', '106', '107', '108',
                '109', '110', '111', '112', '113', '114', '115', '116',
                '117', '118', '119', '120', '121', '122', '123', '124',
                '125', '126', '127',
            ])
            ->delete();
    }
};

    