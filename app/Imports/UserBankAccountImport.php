<?php

namespace App\Imports;

use App\Models\User;
use App\Models\User\UserBankAccount;
use App\Models\CodeMaster;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class UserBankAccountImport implements OnEachRow, WithHeadingRow, WithChunkReading, SkipsOnFailure
{
    use SkipsFailures;

    /** @var array<string,string> username => user_id (uuid) */
    protected array $userIdCache = [];

    /** @var array<string,string> bank_code => code_master_id (uuid) */
    protected array $bankCodeCache = [];

    public function __construct(
        protected ?string $actorUserId = null,          // created_by / updated_by
        protected bool $resolveBankViaCodeMaster = true,// toggle CodeMaster lookup
        protected ?string $bankCodeMasterType = 'bank'  // your CM taxonomy
    ) {}

    public function onRow(Row $row): void
    {
        $r = $row->toArray();

        // 1) Normalize inputs
        $noKp   = trim((string)($r['no_kp'] ?? ''));
        $name   = trim((string)($r['name'] ?? ''));
        $bank   = strtoupper(trim((string)($r['bank'] ?? '')));
        $noBank = $this->normalizeAccount((string)($r['no_bank'] ?? ''));

        // 2) Validate (fast-fail, collect all errors first)
        $errors = [];
        if ($noKp === '')   $errors[] = 'no_kp is required';
        if ($name === '')   $errors[] = 'name is required';
        if ($bank === '')   $errors[] = 'bank is required';
        if ($noBank === '') $errors[] = 'no_bank is required';

        // 3) Resolve user
        $userId = $noKp !== '' ? $this->getUserIdByUsername($noKp) : null;
        if (!$userId) $errors[] = 'User not found by username (NO_KP)';

        // 4) Resolve bank (either accept UUID or map via CodeMaster)
        $bankCodeCmId = $bank;
        if ($this->resolveBankViaCodeMaster) {
            $bankCodeCmId = $this->getBankCodeMasterId($bank);
            if (!$bankCodeCmId) $errors[] = 'Bank code not found in CodeMaster';
        }

        // 5) If anything failed → record failure, DO NOT write
        if (!empty($errors)) {
            $this->failures()->push(new \Maatwebsite\Excel\Validators\Failure(
                $row->getIndex(),
                'row',
                $errors,
                $r
            ));
            return;
        }

        // 6) Atomic write (per row)
        DB::transaction(function () use ($userId, $noBank, $bankCodeCmId, $name) {
            // Unique identity of a bank account per user & bank
            $attrs = [
                'user_id'         => $userId,
                'account_number'  => $noBank,
                'bank_code_cm_id' => $bankCodeCmId,
            ];

            $values = [
                'account_owner' => $name,
                'updated_by'    => $this->actorUserId,
            ];

            $uba = UserBankAccount::firstOrNew($attrs);

            if (!$uba->exists) {
                $uba->id         = (string) Str::uuid();
                $uba->created_by = $this->actorUserId;
            }

            $uba->fill($values);
            $uba->save();
        }, 3); // retry up to 3 times on deadlocks
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    /** --- Helpers --- */

    protected function getUserIdByUsername(string $username): ?string
    {
        if ($username === '') return null;

        if (!array_key_exists($username, $this->userIdCache)) {
            $this->userIdCache[$username] = (string) User::query()
                ->where('username', $username)
                ->value('id');
        }
        return $this->userIdCache[$username] ?: null;
    }

    protected function getBankCodeMasterId(string $bankCodeOrId): ?string
    {
        if (Str::isUuid($bankCodeOrId)) {
            return $bankCodeOrId; // already a CM UUID
        }

        if (!array_key_exists($bankCodeOrId, $this->bankCodeCache)) {
            $this->bankCodeCache[$bankCodeOrId] = (string) CodeMaster::query()
                ->when($this->bankCodeMasterType, fn($q) => $q->where('type', $this->bankCodeMasterType))
                ->where('code', $bankCodeOrId)
                ->value('id');
        }
        return $this->bankCodeCache[$bankCodeOrId] ?: null;
    }

    protected function normalizeAccount(string $raw): string
    {
        // keep digits & letters; drop spaces/dashes
        return preg_replace('/[^A-Za-z0-9]/', '', $raw) ?: $raw;
    }
}
