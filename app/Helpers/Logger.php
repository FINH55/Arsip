<?php

namespace App\Helpers;

use App\Models\ActivityLog;

class Logger
{
    /**
     * Log user activity.
     *
     * @param string $action The action performed (e.g., 'CREATE', 'UPDATE').
     * @param string $subject The subject of the action (e.g., 'Arsip: ABC/123').
     * @param string|null $description Additional details.
     * @return void
     */
    public static function log($action, $subject, $description = null)
    {
        try {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => strtoupper($action),
                'subject' => $subject,
                'description' => $description,
                'ip_address' => request()->ip(),
            ]);
        } catch (\Exception $e) {
            // Silently fail if logging fails to prevent breaking the main flow
            // OR log to Laravel log if needed: \Log::error('Audit Log Error: ' . $e->getMessage());
        }
    }
}
