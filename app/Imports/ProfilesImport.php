<?php

namespace App\Imports;

use App\Models\User;
use App\Models\CodeMaster;
use App\Models\Parliament;
use App\Models\ParliamentSeat;
use App\Models\ProfileUsers;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Row;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;

class ProfilesImport extends StringValueBinder implements
    OnEachRow,
    WithHeadingRow,
    WithChunkReading,
    WithCustomValueBinder
{
    /** @var array<string,int|string> */
    private $statesMap;
    /** @var array<string,int|string> */
    private $parliamentMap;
    /** @var array<string,int|string> */
    private $seatMap;
    private $userTypeId;
    private $poskodAsString;
    private $defaultNoPhone;

    public function __construct($poskodAsString = true, $defaultNoPhone = '')
    {
        // Preload lookups ONCE (not per-row)
        $this->statesMap = CodeMaster::where('type', 'state')
            ->get(['id', 'name'])
            ->mapWithKeys(function ($cm) {
                return [strtoupper($cm->name) => $cm->id];
            })
            ->toArray();

        $this->parliamentMap = Parliament::pluck('id', 'parliament_code')
            ->mapWithKeys(function ($id, $code) {
                return [strtoupper($code) => $id];
            })
            ->toArray();

        $this->seatMap = ParliamentSeat::pluck('id', 'parliament_seat_code')
            ->mapWithKeys(function ($id, $code) {
                return [strtoupper($code) => $id];
            })
            ->toArray();

        $this->userTypeId = CodeMaster::where('type', 'user_type')
            ->where('code', '2')
            ->value('id');

        $this->poskodAsString = $poskodAsString;
        $this->defaultNoPhone = $defaultNoPhone;
    }

    public function onRow(Row $row): void
    {
        if (! $this->userTypeId) {
            throw new \RuntimeException('Missing codemaster for user_type=2');
        }

        // Normalize headers to UPPERCASE keys
        $r   = $row->toArray();
        $row = [];
        foreach ($r as $k => $v) {
            $row[strtoupper((string) $k)] = $v;
        }

        // Required
        $name = trim((string)(isset($row['NAMA']) ? $row['NAMA'] : ''));
        $noKp = trim((string)(isset($row['NO_KP']) ? $row['NO_KP'] : ''));

        if ($name === '' && $noKp === '') {
            return; // skip empty row
        }

        if ($name === '' || $noKp === '') {
            $rowNum = isset($row['__rowNum']) ? $row['__rowNum'] : '';
            throw new \RuntimeException("Row {$rowNum}: missing NAMA or NO_KP");
        }

        // Find user
        $user = User::where('username', $noKp)->first();
        if (! $user) {
            $rowNum = isset($row['__rowNum']) ? $row['__rowNum'] : '';
            throw new \RuntimeException("Row {$rowNum}: user not found for NO_KP {$noKp}");
        }

        // Optional columns
        $alamat1 = isset($row['ADDRESS1']) ? $row['ADDRESS1'] : null;
        $alamat2 = isset($row['ADDRESS2']) ? $row['ADDRESS2'] : null;
        $alamat3 = isset($row['ADDRESS3']) ? $row['ADDRESS3'] : null;
        $bandar  = isset($row['BANDAR'])   ? $row['BANDAR']   : null;
        $negeri  = isset($row['NEGERI'])   ? $row['NEGERI']   : null;

        $poskod  = $this->preparePoskod(isset($row['POSKOD']) ? $row['POSKOD'] : null);
        $phone   = isset($row['TEL_BIMBIT']) ? (string) $row['TEL_BIMBIT'] : $this->defaultNoPhone;

        // Codes
        $kodParl = $this->cleanParlCode(isset($row['KOD_PARLIMEN']) ? $row['KOD_PARLIMEN'] : null);
        $kodDun  = $this->cleanDunCode(isset($row['KOD_DUN']) ? $row['KOD_DUN'] : null);

        $stateId          = $negeri ? (isset($this->statesMap[strtoupper((string) $negeri)]) ? $this->statesMap[strtoupper((string) $negeri)] : null) : null;
        $parliamentId     = $kodParl ? (isset($this->parliamentMap[strtoupper($kodParl)]) ? $this->parliamentMap[strtoupper($kodParl)] : null) : null;
        $parliamentSeatId = $kodDun  ? (isset($this->seatMap[strtoupper($kodDun)]) ? $this->seatMap[strtoupper($kodDun)] : null) : null;

        // Upsert profile
        $profile = ProfileUsers::firstOrNew(['user_id' => $user->id]);
        if (! $profile->exists) {
            $profile->id = (string) Str::uuid();
        }

        $profile->name            = $name;
        $profile->icno            = $noKp;
        $profile->address1        = $alamat1 ?: null;
        $profile->address2        = $alamat2 ?: null;
        $profile->address3        = $alamat3 ?: null;
        $profile->poskod          = $poskod;
        $profile->state           = $stateId;
        $profile->no_phone        = $phone;
        $profile->district        = $bandar ?: null;
        $profile->email           = $user->email;
        $profile->is_active       = true;
        $profile->user_type       = $this->userTypeId;
        $profile->parliament      = $parliamentId;
        $profile->parliament_seat = $parliamentSeatId;

        $profile->save();
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    private function cleanParlCode($raw)
    {
        if (! $raw) {
            return null;
        }
        return ltrim(strtoupper($raw), 'P');
    }

    private function cleanDunCode($raw)
    {
        if (! $raw) {
            return null;
        }
        return ltrim(strtoupper($raw), 'N');
    }

    private function preparePoskod($raw)
    {
        if (! $raw) {
            return $this->poskodAsString ? null : 0;
        }

        $digits = preg_replace('/\D+/', '', (string) $raw);
        if ($digits === '') {
            return $this->poskodAsString ? null : 0;
        }

        return $this->poskodAsString ? $digits : (int) $digits;
    }
}
