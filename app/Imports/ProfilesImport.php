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
    private $parliamentMap; // by NAME

    /** @var array<string,int|string> */
    private $seatMap; // by NAME

    private $userTypeId;
    private $poskodAsString;
    private $defaultNoPhone;

    public function __construct($poskodAsString = true, $defaultNoPhone = '')
    {
        $this->statesMap = CodeMaster::where('type', 'state')
            ->get(['id', 'name'])
            ->mapWithKeys(fn ($cm) => [strtoupper(trim($cm->name)) => $cm->id])
            ->toArray();

        // ✅ PARLIAMENT column is parliament_name
        $this->parliamentMap = Parliament::pluck('id', 'parliament_name')
            ->mapWithKeys(fn ($id, $name) => [strtoupper(trim((string) $name)) => $id])
            ->toArray();

        // ✅ SEAT column is parliament_seat_name
        $this->seatMap = ParliamentSeat::pluck('id', 'parliament_seat_name')
            ->mapWithKeys(fn ($id, $name) => [strtoupper(trim((string) $name)) => $id])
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

        // Normalize headers to UPPERCASE keys (keep underscores)
        $r = $row->toArray();
        $data = [];
        foreach ($r as $k => $v) {
            $data[strtoupper((string) $k)] = $v;
        }

        $rowNum = $row->getIndex();

        // Required fields
        $name = trim((string) ($data['NAMA'] ?? ''));
        $noKp = trim((string) ($data['NO_KP'] ?? ''));

        if ($name === '' && $noKp === '') {
            return;
        }

        if ($name === '' || $noKp === '') {
            throw new \RuntimeException("Row {$rowNum}: missing NAMA or NO_KP");
        }

        // Clean KP to match users.username (remove spaces/hyphens)
        $noKp = $this->cleanNumber($noKp);

        $user = User::where('username', $noKp)->first();
        if (! $user) {
            throw new \RuntimeException("Row {$rowNum}: user not found for NO_KP {$noKp}");
        }

        // Optional columns
        $alamat1 = $data['ALAMAT1'] ?? null;
        $alamat2 = $data['ALAMAT2'] ?? null;
        $alamat3 = $data['ALAMAT3'] ?? null;
        $bandar  = $data['BANDAR']  ?? null;
        $negeri  = $data['NEGERI']  ?? null;

        $poskod = $this->preparePoskod($data['POSKOD'] ?? null);

        // TEL_BIMBIT: remove '-' & spaces, keep only digits if possible
        $rawPhone = $this->pick($data, ['TEL_BIMBIT', 'NO_BIMBIT', 'TEL']);
        $phone = $this->cleanPhone($rawPhone);

        // ====== STATE ======
        $stateKey = $this->normalizeState($negeri);
        $stateId  = $stateKey ? ($this->statesMap[$stateKey] ?? null) : null;

        // ====== PARLIAMENT (name only OR old "P.xxx Name") ======
        $rawParl  = $this->pick($data, ['KOD_PARLIMEN', 'PARLIMEN']);
        $parlKey  = $this->normalizeParliamentOrSeat($rawParl);
        $parliamentId = $parlKey ? ($this->parliamentMap[$parlKey] ?? null) : null;

        // ====== DUN/SEAT (name only OR old "N.xx Name") ======
        $rawDun   = $this->pick($data, ['KOD_DUN', 'DUN', 'PARLIMEN_SEAT']);
        $seatKey  = $this->normalizeParliamentOrSeat($rawDun);
        $parliamentSeatId = $seatKey ? ($this->seatMap[$seatKey] ?? null) : null;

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

    private function pick(array $data, array $keys)
    {
        foreach ($keys as $k) {
            $key = strtoupper($k);
            if (array_key_exists($key, $data) && $data[$key] !== null && $data[$key] !== '') {
                return $data[$key];
            }
        }
        return null;
    }

    private function cleanNumber(?string $val): ?string
    {
        if ($val === null) return null;
        return preg_replace('/[\s-]+/', '', $val);
    }

    private function cleanPhone($raw): string
    {
        if ($raw === null || $raw === '') {
            return $this->defaultNoPhone;
        }

        $s = $this->cleanNumber((string) $raw);

        // If after cleaning there are no digits, fallback
        $digits = preg_replace('/\D+/', '', $s);
        return $digits !== '' ? $digits : $this->defaultNoPhone;
    }

    /**
     * Normalize state names / aliases from Excel
     */
    private function normalizeState($negeri): ?string
    {
        if (! $negeri) return null;

        $n = strtoupper(trim((string) $negeri));

        $aliases = [
            'KL'               => 'W.P. KUALA LUMPUR',
            'KUALA LUMPUR'     => 'W.P. KUALA LUMPUR',
            'WP KUALA LUMPUR'  => 'W.P. KUALA LUMPUR',
            'W.P KUALA LUMPUR' => 'W.P. KUALA LUMPUR',
            'PUTRAJAYA'        => 'W.P. PUTRAJAYA',
            'WP PUTRAJAYA'     => 'W.P. PUTRAJAYA',
            'LABUAN'           => 'W.P. LABUAN',
            'WP LABUAN'        => 'W.P. LABUAN',
        ];

        return $aliases[$n] ?? $n;
    }

    /**
     * Accept name-only, or strip old prefixes like "P.192 Mas Gading"
     * and "N.01 Opar", then uppercase for map lookup.
     */
    private function normalizeParliamentOrSeat($val): ?string
    {
        if (! $val) return null;

        $s = trim((string) $val);

        // strip leading "P.xxx " or "N.xx " if present
        $s = preg_replace('/^[A-Z]\.\d+\s*/', '', $s);

        return strtoupper(trim($s)) ?: null;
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
