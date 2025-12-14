<?php

namespace App\Listeners;

use App\Events\InterviewCompleted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HandleInterviewCompleted
{
    public function handle(InterviewCompleted $event): void
    {
        Log::info('Handling InterviewCompleted event', ['interview_id' => $event->interview->id]);
        $interview = $event->interview;

        try {
            DB::transaction(function () use ($interview) {
                $boatAppId = $interview->boat_app_id;
                $interviewNo = $interview->interview_no;

                $interview->updateQuietly(['interview_no' => null]);

                DB::table('boat_license_application_interview')
                    ->where('boat_app_id', $boatAppId)
                    ->whereNotNull('interview_no')
                    ->where('interview_no', '>', $interviewNo)
                    ->decrement('interview_no');
            });

            Log::info(' InterviewCompleted event handled', [
                'interview_id' => $interview->id,
                'boat_app_id' => $interview->boat_app_id,
            ]);
        } catch (\Throwable $e) {
            Log::error('InterviewCompleted handling failed', [
                'error' => $e->getMessage(),
                'interview_id' => $interview->id,
            ]);
        }
    }
}
