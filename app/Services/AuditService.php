<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

/** Auditoria centralizada */
class AuditService
{
    public static function log(string $action, ?object $subject = null, array $properties = []): void
    {
        ActivityLog::create([
            'user_id'      => Auth::id(),
            'action'       => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject?->getKey(),
            'properties'   => $properties,
            'ip_address'   => Request::ip(),
            'user_agent'   => substr((string) Request::header('User-Agent'), 0, 255),
            'created_at'   => now(),
        ]);
    }
}
