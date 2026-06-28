<?php

namespace App\Http\Middleware;

use App\Services\AuditService;
use Closure;
use Illuminate\Http\Request;

/** Log automatico de acoes nao-GET autenticadas */
class LogActivity
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        if ($request->user() && ! $request->isMethod('get')) {
            AuditService::log(strtolower($request->method()) . '.' . $request->path());
        }
        return $response;
    }
}
