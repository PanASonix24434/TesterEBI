<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;


class UsersImport implements ToModel, WithHeadingRow, WithChunkReading
{
    /**
     * Map each row into a User model.
     *
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Normalize header keys
        $row = array_change_key_case($row, CASE_UPPER);

        $name = (string)($row['NAMA'] ?? '');
        $noKp = (string)($row['NO_KP'] ?? '');

        if ($name === '' || $noKp === '') {
            return null; // skip invalid rows
        }

        // Clean KP (remove spaces/hyphens)
        $noKp = preg_replace('/[\s-]+/', '', $noKp);

        // Upsert manually: return new User, or update if exists
        $user = User::firstOrNew(['username' => $noKp]);

        if (! $user->exists) {
            $user->id                = (string) Str::uuid();
            $user->password          = Hash::make('Pass@123');
            $user->email_verified_at = now();
            $user->is_active         = true;
            $user->is_admin          = false;
        }

        $user->name  = $name;
        $user->email = $noKp . '@example.com';

        $user->save();

        return $user;
    }

    /**
     * Tell Laravel Excel to treat first row as header row.
     */
    public function headingRow(): int
    {
        return 1;
    }

    /**
     * Process rows in chunks to avoid memory issues.
     */
    public function chunkSize(): int
    {
        return 1000;
    }
}
