<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

/**
 * Memory-safe import: assigns a single role_id to users found by NO_KP.
 */
class UserRolesImport implements OnEachRow, WithHeadingRow, WithChunkReading
{
    /** @var string */
    private $roleId;

    public function __construct(string $roleId)
    {
        $this->roleId = $roleId;
    }

    public function onRow(Row $row): void
    {
        // Normalize to UPPERCASE keys
        $input = $row->toArray();
        $data  = [];
        foreach ($input as $k => $v) {
            $data[strtoupper((string) $k)] = $v;
        }

        // Require NO_KP
        $noKp = isset($data['NO_KP']) ? trim((string) $data['NO_KP']) : '';
        if ($noKp === '') {
            return; // skip empty
        }

        // If your Excel sometimes has spaces/hyphens in IC, uncomment:
        // $noKp = preg_replace('/[\s-]+/', '', $noKp);

        // Find user by username
        $userId = User::where('username', $noKp)->value('id');
        if (! $userId) {
            // Optional: log via stdout if running as seeder, else silently skip
            // fwrite(STDERR, "User not found for NO_KP={$noKp}\n");
            return;
        }

        // Upsert pivot (user_role). If your pivot has timestamps, use the commented version.
        DB::table('user_role')->updateOrInsert(
            ['user_id' => $userId, 'role_id' => $this->roleId],
            [] // if pivot has created_at/updated_at NOT NULL, use: ['created_at' => now(), 'updated_at' => now()]
        );
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
