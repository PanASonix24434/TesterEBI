<?php

namespace App\Imports;

use App\Models\User;
use App\Models\CodeMaster;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Row;

class UserRolesImport implements OnEachRow, WithHeadingRow, WithChunkReading
{
    private string $roleId;
    private string $userTypeId;
    private string $userTypeCode;

    public function __construct(string $roleId, string $userTypeId)
    {
        $this->roleId     = $roleId;
        $this->userTypeId = $userTypeId;

        // Lookup user_type code once
        $code = CodeMaster::where('type', 'user_type')
            ->where('id', $userTypeId)
            ->value('code');

        if (! $code) {
            throw new \RuntimeException("Invalid user_type id: {$userTypeId}");
        }

        $this->userTypeCode = (string) $code;
    }

    public function onRow(Row $row): void
    {
        // Normalize headers
        $r = $row->toArray();
        $data = [];
        foreach ($r as $k => $v) {
            $data[strtoupper((string) $k)] = $v;
        }

        $noKp = trim((string)($data['NO_KP'] ?? ''));
        if ($noKp === '') return;

        // Clean KP to match users.username
        $noKp = preg_replace('/[\s-]+/', '', $noKp);

        $user = User::where('username', $noKp)->first();
        if (! $user) return;

        /**
         * A) Bind user_id + role_id into pivot table user_role
         * No "id" column in pivot, so use relationship.
         */
        $user->roles()->syncWithoutDetaching([$this->roleId]);

        /**
         * B) Store user_type CODE into users.user_type
         */
        if ((string) $user->user_type !== $this->userTypeCode) {
            $user->forceFill([
                'user_type' => $this->userTypeCode,
            ])->save();
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
