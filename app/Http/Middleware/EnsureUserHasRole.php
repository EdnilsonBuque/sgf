<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Restringe rotas para usuarios com role especifica. Uso: ->middleware('role:admin') */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = $request->user();
        if (! $user || $user->role !== $role) {
            abort(403, 'Acesso restrito.');
        }
        return $next($request);
    }
}
