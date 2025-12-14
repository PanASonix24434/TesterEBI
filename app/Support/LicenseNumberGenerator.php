<?php

// app/Support/LicenseNumberGenerator.php
namespace App\Support;

trait LicenseNumberGenerator
{
    protected array $typePrefixes = [
        'license' => 'LIC',
        'grant'   => 'GRN',
        'card'    => 'CRD',
    ];

    // Build NEXT candidate (NOT saved)
   public function makeLicenseNumber(string $type, int $pad = 4, int $maxTries = 20): string
{
    $prefix = $this->typePrefixes[$type] ?? 'LIC';
    $date   = now()->format('Ymd');          // daily scope
    $base   = "{$prefix}-{$date}";

    // 1) Get latest for today to seed the counter
    $latest = static::query()
        ->where('license_no', 'LIKE', "{$base}-%")
        ->orderByDesc('license_no')
        ->value('license_no');

    $n = 0;
    if ($latest && preg_match('/-(\d{'.$pad.'})$/', $latest, $m)) {
        $n = (int) $m[1];
    }

    // 2) Loop until we find a free candidate
    for ($i = 0; $i < $maxTries; $i++) {
        $n++;
        $candidate = "{$base}-" . str_pad((string) $n, $pad, '0', STR_PAD_LEFT);

        $exists = static::query()
            ->where('license_no', $candidate)
            ->exists();

        if (! $exists) {
            return $candidate; // ✅ unique
        }
        // else keep trying with next n
    }

    // 3) Give up (very unlikely unless heavy race)
    throw new \RuntimeException('Unable to generate a unique license number.');
}

    // Static convenience (preview only)
    public static function nextLicenseNumber(string $type, int $pad = 4): string
    {
        $model = new static();
        return $model->makeLicenseNumber($type, $pad);
    }
}
