<?php

namespace App\Support;

trait GeneratesReferenceNumber
{
    protected static function bootGeneratesReferenceNumber(): void
    {
        static::creating(function ($model) {
            if (! empty($model->reference_no)) return;

            $prefix = 'APP';
            $date   = now()->format('Ymd');          // e.g. 20251012
            $base   = "{$prefix}-{$date}";           // APP-20251012

            // find latest today like APP-20251012-0007
            $latest = $model->newQuery()
                ->where('reference_no', 'LIKE', "{$base}-%")
                ->orderByDesc('reference_no')
                ->value('reference_no');

            $n = 0;
            if ($latest && preg_match('/-(\d{4})$/', $latest, $m)) {
                $n = (int) $m[1];
            }

            // loop until unique (handles rare race conditions)
            do {
                $n++;
                $candidate = "{$base}-" . str_pad((string)$n, 4, '0', STR_PAD_LEFT);
            } while ($model->newQuery()->where('reference_no', $candidate)->exists());

            $model->reference_no = $candidate;
        });
    }
}
