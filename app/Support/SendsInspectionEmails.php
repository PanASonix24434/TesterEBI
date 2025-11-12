<?php

namespace App\Support;

use App\Mail\InspectionNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;

trait SendsInspectionEmails
{
    /**
     * Collect recipients (fixed + internal extra + external), dedupe by email,
     * and send a simple test email to each. Returns count of recipients emailed.
     */
    protected function emailInspectionRecipients(Request $request): int
    {
        // 1) Internal IDs from fixed + dynamic rows
        $fixedIds = collect($request->input('assigned_internal_fixed', []))
            ->pluck('user_id')->filter();

        $extraIds = collect($request->input('assigned_internal_extra', []))
            ->pluck('user_id')->filter();

        $internalIds = $fixedIds->merge($extraIds)->unique()->values();

        // 2) Resolve internal users (name + email)
        $internalRecipients = User::whereIn('id', $internalIds)
            ->get(['name', 'email'])
            ->filter(fn($u) => filled($u->email))
            ->map(fn($u) => ['name' => $u->name, 'email' => $u->email]);

        // 3) External rows (role chosen ⇒ use typed name + email)
        $externalRecipients = collect($request->input('assigned_external_extra', []))
            ->filter(fn($row) => filled($row['role_key'] ?? null))
            ->map(fn($row) => [
                'name' => trim((string) ($row['user_name'] ?? '')),
                'email' => trim((string) ($row['email'] ?? '')),
            ])
            ->filter(fn($r) => filled($r['email']));

        // 4) Merge + dedupe by email
        $recipients = $internalRecipients
            ->concat($externalRecipients)
            // ->unique('email')
            ->values();

        // 5) Send (switch to ->queue() in production)
        foreach ($recipients as $r) {
            Mail::to(new Address($r['email'], $r['name'] ?: null))
                ->send(new InspectionNotification());
        }

        return $recipients->count();
    }
}
