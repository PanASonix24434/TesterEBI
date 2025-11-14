<?php

namespace App\Services;

use App\Models\AuditTrail\IdentityAuditTrail;
use Illuminate\Support\Facades\Log;

class IdentityAuditTrailService
{
    /**
     * Logs a request to the identity audit trail.
     *
     * @param string|null $request The request indicator.
     * @param string|null $user The ID of the user who made the request.
     * @param string|null $icNumber The IC number associated with the request.
     * @param string|null $details Additional details about the request.
     * @param string|null $dateTime The date and time of the request.
     * @return IdentityAuditTrail
     */
    public function logRequest(string|null $request, string|null $user, string|null $icNumber, string|null $details, string|null $dateTime): IdentityAuditTrail
    {
        // code to log the action
        Log::info('Action: ' . $request . ', User: ' . $user . ', IC Number: ' . $icNumber . ', Details: ' . $details);
        $model = \App\Models\AuditTrail\IdentityAuditTrail::create([
            'request_date_time' => $dateTime,
            'request_indicator' => $request,
            'user_id' => $user,
            'ic_no' => $icNumber
        ]);
        $model->save();
        return $model;
    }


    /**
     * Logs a response to the identity audit trail.
     *
     * @param string|null $response The response indicator.
     * @param string|null $user The ID of the user who made the response.
     * @param string|null $icNumber The IC number associated with the request.
     * @param string|null $details Additional details about the response.
     * @param string|null $dateTime The date and time of the response.
     * @return IdentityAuditTrail
     */
    public function logResponse(string|null $response, string|null $user, string|null $icNumber, string|null $details, string|null $dateTime): IdentityAuditTrail
    {
        // code to log the response
        Log::info('Response: ' . $response . ', User: ' . $user . ', Module: ' . $icNumber . ', Details: ' . $details);
        $model = \App\Models\AuditTrail\IdentityAuditTrail::create([
            'response_date_time' => $dateTime,
            'reply_indicator' => $response,
            'user_id' => $user,
            'ic_no' => $icNumber
        ]);
        $model->save();
        return $model;
    }
}
