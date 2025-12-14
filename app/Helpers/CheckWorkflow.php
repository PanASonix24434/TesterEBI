<?php

use App\Models\SupportDocument\RefCauseLetterWorkflow;

if (!function_exists('checkWorkflow')) {
    function checkWorkflow($workflowId)
    {
        $current = RefCauseLetterWorkflow::find($workflowId);

        $refWorkflow = RefCauseLetterWorkflow::where('name', $current->name)
            ->where('step_order', '>', $current->step_order)
            ->orderBy('step_order', 'asc')
            ->first();

        return $refWorkflow;
    }
}
