<?php

namespace App\Helpers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class AuditHelper
{
    public static function log($action, $module, $description = null)
    {
        ActivityLog::create([
            'user_id'     => Auth::id(),
            'role'        => Auth::user()->role ?? 'guest',
            'action'      => $action,
            'module'      => $module,
            'description' => $description,
            'ip_address'  => request()->ip(),
            'user_agent'  => substr(request()->userAgent() ?? '', 0, 250),
        ]);
    }
}