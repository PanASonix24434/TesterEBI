<?php
namespace App\Support;

use App\Models\ApplicationLog;
use App\Models\Application;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

trait CreatesApplicationLog
{
    /**
     * Create an ApplicationLog using the current authenticated user as created_by.
     *
     * @param  Application|string  $application   Application model or UUID
     * @param  string|null         $applicationStatusId
     * @param  string|null         $remarks
     * @param  string|null         $reviewStatus  One of ApplicationLog::REVIEW_STATUS_VALUES or null
     */
    protected function createApplicationLog(
        Application|string $application,
        ?string $applicationStatusId,
        ?string $remarks,
        ?string $reviewStatus
    ): ApplicationLog {
        $applicationId = $application instanceof Model ? $application->getKey() : $application;

        if (!is_null($reviewStatus) && !in_array($reviewStatus, ApplicationLog::REVIEW_STATUS_VALUES, true)) {
            throw new InvalidArgumentException("Invalid review_status: {$reviewStatus}");
        }

        return ApplicationLog::create([
            'application_id'        => $applicationId,
            'application_status_id' => $applicationStatusId,
            'remarks'               => $remarks,
            'review_status'         => $reviewStatus,         // may be null
            'created_by'            => auth()->id(),      
        ]);
    }
}
