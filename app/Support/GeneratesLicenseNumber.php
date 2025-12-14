<?php

namespace App\Support;

use App\Models\Application;
use App\Models\ApplicationLicense;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;

trait GeneratesLicenseNumber
{
    /**
     * Format like: LIC-YYYY-ABC123 (A–Z0–9, configurable length).
     */
    protected function makeLicenseNo(string $prefix = 'LIC', int $randLen = 6): string
    {
        $year = now()->format('Y');
        $rand = strtoupper(Str::random($randLen)); // A–Z0–9
        return sprintf('%s-%s-%s', $prefix, $year, $rand);
    }

    /**
     * Ensure the application has a license row; create with a unique license_no if missing.
     * Returns the ApplicationLicense model.
     */
    protected function ensureLicenseFor(Application $application, string $prefix = 'LIC', int $randLen = 6): ApplicationLicense
    {
        if ($application->license) {
            return $application->license;
        }

        // Try a few times in case of unique collisions
        for ($i = 0; $i < 5; $i++) {
            $candidate = $this->makeLicenseNo($prefix, $randLen);

            $row = new ApplicationLicense([
                'application_id' => $application->id,  // PK in your table
                'license_no' => $candidate,
                'created_by' => auth()->id(),
            ]);

            try {
                $row->save(); // unique index on license_no enforces uniqueness
                return $row;
            } catch (QueryException $e) {
                $msg = strtolower($e->getMessage());
                // Retry only on unique/duplicate constraint; otherwise bubble up
                if (!str_contains($msg, 'unique') && !str_contains($msg, 'duplicate')) {
                    throw $e;
                }
            }
        }

        throw new \RuntimeException('Gagal jana nombor lesen unik selepas beberapa cubaan.');
    }
}
