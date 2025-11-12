<?php

namespace App\Support;

use App\Models\Application;
use App\Models\ApplicationLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

trait BuildsApplicationTimeline
{
    /**
     * Build timeline items for a given Application (model or UUID).
     *
     * @param  \App\Models\Application|string  $application  Application model or its UUID
     * @return \Illuminate\Support\Collection  // collection of associative arrays ready for Blade
     */
    protected function buildApplicationTimeline(Application|string $application): Collection
    {
        $applicationId = $application instanceof Model ? $application->getKey() : $application;

        return ApplicationLog::query()
            ->where('application_id', $applicationId)
            ->with(['status', 'creator.entity'])   // relies on relations on the model
            ->orderBy('created_at')
            ->get()
            ->map(function (ApplicationLog $log): array {
                // Prefer Codemaster status name; fallback to review_status (prettified) or '-'
                $title = $log->status->name_ms
                    ?? (filled($log->review_status) ? Str::headline($log->review_status) : '-');

                return [
                    'title'    => $title,
                    'status'   => $log->review_status ?? '-',
                    'ulasan'   => $log->remarks ?? '-',
                    'pelaku'   => data_get($log, 'creator.name', '-'),
                    'peranan'  => data_get($log, 'creator.name', '-'), // adjust if you have a proper role field
                    'pejabat'  => data_get($log, 'creator.entity.entity_name', '-'),
                    'negeri'   => data_get($log, 'creator.state_id', '-'),
                    'datetime' => optional($log->created_at)->toDateTimeString(),
                ];
            });
    }
}
